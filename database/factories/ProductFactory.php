<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Merchant;
use App\Models\Category;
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
            'merchant_id' => Merchant::factory(),
            'category_id' => Category::factory(),
            'name' => $this->faker->word(),
            'price' => $this->faker->randomFloat(2, 5, 100),
        ];
    }
}
