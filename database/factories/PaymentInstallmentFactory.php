<?php

namespace Database\Factories;

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentInstallment>
 */
class PaymentInstallmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_plan_id' => PaymentPlan::factory(),
            'amount' => fake()->randomFloat(2, 10000, 10000000),
            'due_date'=> fake()->dateTimeThisYear,
            'paid_at'=> fake()->dateTimeThisMonth,
            'status' => fake()->randomElement(['pending', 'paid', 'overdue'])
        ];
    }
}
