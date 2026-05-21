<?php

namespace Database\Factories;

use App\Models\MeetingDecision;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeetingDecisionFactory extends Factory
{
    protected $model = MeetingDecision::class;

    public function definition(): array
    {
        return [
            'decision' => fake()->sentence(),
            'pic' => fake()->name(),
            'deadline' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'status' => fake()->randomElement(['pending', 'done']),
        ];
    }
}
