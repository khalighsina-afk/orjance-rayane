<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'قطغات کامپیوتر','قطعات لپ تاپ','لپ تاپ','کیس اسمبل شده','موبایل','اکسسوری موبایل','اکسسوری کامپیوتر','اکسسوری لپ تاپ'
            ]),
            'description' => 'دسکریپشن کتگوری'
        ];
    }
}
