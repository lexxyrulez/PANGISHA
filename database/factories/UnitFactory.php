<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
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
            'name' => 'Room '.fake()->numberBetween(1, 30),
            'type' => 'master',
            'bedrooms' => 1,
            'rent_amount' => 150000,
            'months_upfront' => 6,
            'features' => ['water', 'luku'],
            'description' => null,
            'is_listed' => true,
            'views' => 0,
        ];
    }

    public function unlisted(): static
    {
        return $this->state(fn (array $attributes) => ['is_listed' => false]);
    }
}
