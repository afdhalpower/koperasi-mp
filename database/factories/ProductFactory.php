<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 1000, 150000),
            'stock' => fake()->numberBetween(0, 100),
            'min_stock' => fake()->randomElement([1, 2, 3, 5, 10]),
            'unit' => fake()->randomElement(['pcs', 'kg', 'liter', 'pack', 'botol', 'bungkus']),
        ];
    }
}
