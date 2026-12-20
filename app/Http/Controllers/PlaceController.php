<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Suggests wards and streets that landlords have already typed, so names stay consistent.
 */
class PlaceController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'field' => ['required', Rule::in(['ward', 'street'])],
            'region' => ['nullable', 'string', 'max:60'],
            'district' => ['nullable', 'string', 'max:60'],
            'ward' => ['nullable', 'string', 'max:80'],
        ]);

        $field = $validated['field'];

        $places = Property::query()
            ->whereNotNull($field)
            ->where($field, '!=', '')
            ->when($validated['region'] ?? null, fn ($query, $region) => $query->where('region', $region))
            ->when($validated['district'] ?? null, fn ($query, $district) => $query->where('district', $district))
            ->when($field === 'street' && ($validated['ward'] ?? null), fn ($query) => $query->where('ward', $validated['ward']))
            ->distinct()
            ->orderBy($field)
            ->limit(200)
            ->pluck($field);

        return response()->json($places);
    }
}
