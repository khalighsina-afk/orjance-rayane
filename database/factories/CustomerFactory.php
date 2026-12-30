<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{

    public function definition(): array
    {
        return [
            'first_name' => fake()->randomElement(['ممد', 'علی', 'مرضا', 'سینا', 'معین', 'ایلیا', 'سکینه', 'صغری', 'صولت', 'فاطمه صادات',
                'یاسینک', 'اسم دختر', 'اسم پسر', 'اسم نان باینری', 'اسم بانان باینری', 'نان بربری',]),
            'last_name' => fake()->randomElement(['پوردهقان','پورولی','خلیق','میرایی','زنباز','دخترکش','پسرکش','ادمکش','جعفری','پیازی','ممدی','واحد',
                'دوانلو','سوختانلو','رجبلو','لو','فامیلی','همسایه']),
            'email' => fake()->email(),
            'address' => 'تهرون، درخونگاه',
            'phone' => fake()->phoneNumber(),
            'description'=>'توضیحات مشتری'
            ];
    }
}
