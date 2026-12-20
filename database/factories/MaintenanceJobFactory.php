<?php

namespace Database\Factories;

use App\Models\MaintenanceJob;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceJob>
 */
class MaintenanceJobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'user_id' => fn (array $attributes) => Property::find($attributes['property_id'])->user_id,
            'unit_id' => null,
            'title' => 'Leaking tap',
            'details' => null,
            'status' => 'pending',
            'reported_on' => today()->toDateString(),
            'done_on' => null,
            'cost' => null,
        ];
    }
}
