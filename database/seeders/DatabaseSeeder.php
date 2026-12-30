<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'phone' => '09123456789',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Categories
        Category::factory()->count(7)->create();

        // 3. Tags
        Tag::factory()->count(5)->create();

        // 4. Products
        Product::factory()->count(30)->create();

        // 5. Customers
        Customer::factory()->count(10)->create();

        // 6. Purchases + Items + Payments
        Purchase::factory()->count(15)->create()->each(function ($purchase) {
            PurchaseItem::factory()->count(3)->create([
                'purchase_id' => $purchase->id,
            ]);

            Payment::factory()->create([
                'purchase_id' => $purchase->id,
            ]);
        });

        // 7. Payment Plans + Installments
        PaymentPlan::factory()->count(5)->create()->each(function ($plan) {
            PaymentInstallment::factory()->count(3)->create([
                'payment_plan_id' => $plan->id,
            ]);
        });
    }
}
