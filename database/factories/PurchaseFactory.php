<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'user_id' => User::factory(),
            'total' => fake()->randomFloat(2, 10000, 1000000),
            'note' => 'یادداشت خرید'
        ];
    }
}
