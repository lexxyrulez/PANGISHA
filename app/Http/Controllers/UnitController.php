<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * A unit is anything rented out on its own: a room, a house, a shop frame, an office.
 */
class UnitController extends Controller
{
    public function create(Property $property): View
    {
        $this->ensureOwns($property);

        $suggestedType = match ($property->type) {
            'house' => 'house',
            'apartments' => 'apartment',
            'commercial' => 'shop',
            'office' => 'office',
            default => 'room',
        };

        return view('units.form', [
            'property' => $property,
            'unit' => new Unit(['type' => $suggestedType, 'bedrooms' => 1, 'months_upfront' => 6, 'is_listed' => true, 'features' => ['water']]),
        ]);
    }

    public function store(Request $request, Property $property): RedirectResponse
    {
        $this->ensureOwns($property);
        $unit = $property->units()->create($this->validated($request));
        $this->savePhotos($request, $property, $unit);

        $next = $request->input('after') === 'another' ? route('units.create', $property) : route('properties.show', $property);

        return redirect($next)->with('status', __(':name saved.', ['name' => $unit->name]));
    }

    public function edit(Unit $unit): View
    {
        $this->ensureOwns($unit->property);

        return view('units.form', ['property' => $unit->property, 'unit' => $unit->load('photos')]);
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $this->ensureOwns($unit->property);
        $unit->update($this->validated($request));
        $this->savePhotos($request, $unit->property, $unit);

        return redirect()->route('properties.show', $unit->property)->with('status', __(':name saved.', ['name' => $unit->name]));
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $property = $unit->property;
        $this->ensureOwns($property);
        Storage::disk('local')->delete($unit->photos()->pluck('path')->all());
        $unit->delete();

        return redirect()->route('properties.show', $property)->with('status', __('Deleted.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'type' => ['required', Rule::in(array_keys(Unit::TYPES))],
            'bedrooms' => ['required', 'integer', 'between:0,20'],
            'rent_amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'months_upfront' => ['required', 'integer', 'between:1,24'],
            'features' => ['nullable', 'array'],
            'features.*' => [Rule::in(array_keys(Unit::FEATURES))],
            'description' => ['nullable', 'string', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:12'],
            'photos.*' => ['image', 'max:10240'],
        ]);

        unset($validated['photos']);

        return [...$validated, 'features' => array_values($validated['features'] ?? []), 'is_listed' => $request->boolean('is_listed')];
    }
}
