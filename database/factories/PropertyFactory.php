<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->lastName().' House',
            'type' => 'rooms',
            'region' => 'Dar es Salaam',
            'district' => 'Ubungo',
            'ward' => 'Sinza',
            'street' => 'Kumekucha',
            'landmark' => null,
            'description' => null,
        ];
    }
}
