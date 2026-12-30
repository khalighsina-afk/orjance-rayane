<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'لپ‌تاپ ایسوس', 'ماوس لاجیتک', 'رم کینگستون',
                'SSD سامسونگ', 'کیبورد مکانیکی', 'هدست گیمینگ',
            ]),
            'price' => fake()->randomFloat(2, 100000, 50000000),
            'quantity' => fake()->numberBetween(0, 100),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'edited_by' => null,
            'description' => 'توضیحات محصول',
            'discount' => fake()->numberBetween(0, 100),

        ];
    }
}
