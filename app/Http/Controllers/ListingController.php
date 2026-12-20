<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The public side: anyone can look for a place to rent and contact the landlord directly.
 */
class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = validator($request->query(), [
            'region' => ['nullable', Rule::in(array_keys(Property::regions()))],
            'district' => ['nullable', 'string', 'max:60'],
            'type' => ['nullable', Rule::in(array_keys(Unit::TYPES))],
            'max' => ['nullable', 'integer', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'between:0,20'],
            'q' => ['nullable', 'string', 'max:80'],
            'sort' => ['nullable', Rule::in(['new', 'cheap', 'dear'])],
        ])->valid();

        $units = Unit::query()
            ->available()
            ->with(['property.photos', 'property.user', 'photos'])
            ->whereHas('property', function (Builder $property) use ($filters) {
                $property
                    ->when($filters['region'] ?? null, fn ($query, $region) => $query->where('region', $region))
                    ->when($filters['district'] ?? null, fn ($query, $district) => $query->where('district', $district))
                    ->when($filters['q'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query
                        ->where('ward', 'like', "%{$search}%")
                        ->orWhere('street', 'like', "%{$search}%")
                        ->orWhere('landmark', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")));
            })
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['max'] ?? null, fn ($query, $max) => $query->where('rent_amount', '<=', $max))
            ->when(isset($filters['bedrooms']), fn ($query) => $query->where('bedrooms', '>=', $filters['bedrooms']))
            ->when(($filters['sort'] ?? 'new') === 'cheap', fn ($query) => $query->orderBy('rent_amount'))
            ->when(($filters['sort'] ?? 'new') === 'dear', fn ($query) => $query->orderByDesc('rent_amount'))
            ->latest('units.updated_at')
            ->paginate(24)
            ->withQueryString();

        return view('listings.index', ['units' => $units, 'filters' => $filters]);
    }

    public function show(Unit $unit): View
    {
        $unit->load(['property.user', 'property.photos', 'photos']);
        $isOwner = auth()->id() === $unit->property->user_id;

        abort_unless($isOwner || (Unit::query()->available()->whereKey($unit->id)->exists()), 404);

        if (! $isOwner) {
            $unit->increment('views');
        }

        return view('listings.show', [
            'unit' => $unit,
            'isOwner' => $isOwner,
            'similar' => Unit::query()->available()
                ->with(['property.photos', 'photos'])
                ->whereKeyNot($unit->id)
                ->whereHas('property', fn (Builder $query) => $query->where('district', $unit->property->district))
                ->limit(4)
                ->get(),
        ]);
    }
}
