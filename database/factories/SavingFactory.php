<?php

namespace Database\Factories;

use App\Models\Saving;
use Illuminate\Database\Eloquent\Factories\Factory;

class SavingFactory extends Factory
{
    protected $model = Saving::class;

    public function definition(): array
    {
        $types = ['pokok', 'wajib', 'sukarela'];
        $amounts = ['pokok' => 50000, 'wajib' => 25000, 'sukarela' => null];

        $type = fake()->randomElement($types);
        $amount = $amounts[$type] ?? fake()->randomFloat(2, 10000, 500000);

        return [
            'type' => $type,
            'amount' => $amount,
            'date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
