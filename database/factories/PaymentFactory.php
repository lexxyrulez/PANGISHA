<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state. The payment belongs to the tenant's landlord.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => fn (array $attributes) => Tenant::find($attributes['tenant_id'])->user_id,
            'amount' => 150000,
            'months' => 1,
            'paid_on' => today()->toDateString(),
            'method' => 'mpesa',
            'reference' => null,
            'notes' => null,
        ];
    }
}
