<?php

namespace Database\Factories;

use App\Models\ProductAddon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductAddon>
 */
class ProductAddonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Extra Cheese', 'Sauce', 'Toppings']),
            'price' => $this->faker->randomFloat(2, 1, 15),
        ];
    }
}
