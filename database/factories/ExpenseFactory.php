<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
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
            'category' => 'water',
            'title' => 'DAWASA bill',
            'amount' => 40000,
            'spent_on' => today()->toDateString(),
            'notes' => null,
        ];
    }
}
