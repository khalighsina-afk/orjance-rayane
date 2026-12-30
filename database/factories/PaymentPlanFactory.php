<?php

namespace Database\Factories;

use App\Models\PaymentPlan;
use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentPlan>
 */
class PaymentPlanFactory extends Factory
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
            'total_amount' => fake()->numberBetween(100000, 10000000),
            'paid_amount' => fake()->numberBetween(10000, 100000),
            'remaining' => fake()->numberBetween(10000, 100000),
        ];
    }
}
