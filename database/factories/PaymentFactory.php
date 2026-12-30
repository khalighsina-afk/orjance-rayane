<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'purchase_id' => Purchase::factory(),
            'amount' => fake()->randomFloat(2, 100000, 50000000),
            'paid_at' => now(),
            'method' => fake()->randomElement(['cash', 'card', 'installment']),
            'discount'=> fake()->numberBetween(0, 100),
            'note' => 'یادداشت پراخت'
        ];
    }
}
