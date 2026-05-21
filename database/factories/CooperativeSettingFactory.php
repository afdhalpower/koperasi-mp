<?php

namespace Database\Factories;

use App\Models\CooperativeSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

class CooperativeSettingFactory extends Factory
{
    protected $model = CooperativeSetting::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->word(),
            'value' => fake()->sentence(),
        ];
    }
}
