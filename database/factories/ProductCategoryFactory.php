<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductCategoryFactory extends Factory
{
    protected $model = ProductCategory::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Makanan Ringan', 'Minuman', 'Sembako', 'Pakaian',
                'Kerajinan Tangan', 'Jasa', 'Peralatan Rumah Tangga',
                'Produk Herbal', 'Aksesoris', 'Hasil Pertanian',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
