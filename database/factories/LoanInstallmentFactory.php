<?php

namespace Database\Factories;

use App\Models\LoanInstallment;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanInstallmentFactory extends Factory
{
    protected $model = LoanInstallment::class;

    public function definition(): array
    {
        return [
            'installment_number' => 1,
            'due_date' => fake()->date(),
            'amount' => fake()->randomFloat(2, 100000, 500000),
            'paid_amount' => 0,
            'paid_at' => null,
            'status' => 'pending',
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $a) => [
            'paid_amount' => $a['amount'],
            'paid_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'status' => 'paid',
        ]);
    }
}
