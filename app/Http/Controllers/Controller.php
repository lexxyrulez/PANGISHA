<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * A landlord's records are private: anything that belongs to someone else does not exist for them.
     */
    protected function ensureOwns(Model $model): void
    {
        abort_unless((int) $model->getAttribute('user_id') === (int) auth()->id(), 404);
    }

    /**
     * Keep a unit id only if that unit is in the given property.
     */
    protected function unitInProperty(mixed $unitId, int $propertyId): ?int
    {
        if (! is_numeric($unitId)) {
            return null;
        }

        return Unit::query()->whereKey((int) $unitId)->where('property_id', $propertyId)->value('id');
    }

    /**
     * Save uploaded photos for a property, or for one unit in it.
     */
    protected function savePhotos(Request $request, Property $property, ?Unit $unit = null): void
    {
        foreach ($request->file('photos', []) as $photo) {
            $property->photos()->create([
                'unit_id' => $unit?->id,
                'path' => $photo->store('photos/'.$property->user_id, 'local'),
            ]);
        }
    }
}
