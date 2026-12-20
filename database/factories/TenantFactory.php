<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state. The tenant belongs to the owner of the unit.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'unit_id' => Unit::factory(),
            'user_id' => fn (array $attributes) => Unit::with('property')->find($attributes['unit_id'])->property->user_id,
            'name' => fake()->name(),
            'phone' => '07'.fake()->numerify('########'),
            'id_number' => null,
            'occupation' => null,
            'starts_on' => today()->subMonths(2)->toDateString(),
            'ended_on' => null,
            'rent_amount' => 150000,
            'deposit' => 0,
            'notes' => null,
        ];
    }

    public function movedOut(): static
    {
        return $this->state(fn (array $attributes) => ['ended_on' => today()->toDateString()]);
    }
}
