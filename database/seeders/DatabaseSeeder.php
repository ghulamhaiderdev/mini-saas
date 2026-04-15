<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Merchant;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\ProductVariation;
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
        // Create 2 merchants
        Merchant::factory(2)->create()->each(function ($merchant) {

            // Create 2 users per merchant
            $users = User::factory(2)->create([
                'merchant_id' => $merchant->id
            ]);

            // Create categories
            $categories = Category::factory(2)->create([
                'merchant_id' => $merchant->id
            ]);

            // Create products
            Product::factory(5)->create([
                'merchant_id' => $merchant->id,
                'category_id' => $categories->random()->id
            ])->each(function ($product) {

                // Variations
                ProductVariation::factory(3)->create([
                    'product_id' => $product->id
                ]);

                // Addons
                ProductAddon::factory(3)->create([
                    'product_id' => $product->id
                ]);
            });
        });
    }
}
