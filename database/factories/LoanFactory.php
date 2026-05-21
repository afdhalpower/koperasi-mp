<?php

namespace Database\Factories;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition(): array
    {
        static $code = 1;
        $amount = fake()->randomElement([500000, 1000000, 2000000, 3000000, 5000000, 7500000, 10000000]);
        $interestRate = fake()->randomFloat(2, 3, 15);
        $tenorMonths = fake()->randomElement([3, 6, 12, 18, 24]);
        $totalRepayment = $amount + ($amount * $interestRate / 100);
        $installmentAmount = $totalRepayment / $tenorMonths;

        return [
            'loan_code' => 'LOAN-' . str_pad($code++, 5, '0', STR_PAD_LEFT),
            'amount' => $amount,
            'interest_rate' => $interestRate,
            'tenor_months' => $tenorMonths,
            'installment_amount' => round($installmentAmount, 2),
            'total_repayment' => round($totalRepayment, 2),
            'status' => fake()->randomElement(['pending', 'approved', 'paid']),
            'approved_at' => null,
            'approved_by' => null,
            'purpose' => fake()->randomElement([
                'Modal usaha',
                'Biaya pendidikan',
                'Renovasi rumah',
                'Pembelian peralatan',
                'Kebutuhan konsumtif',
                'Biaya kesehatan',
            ]),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $a) => [
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => 1,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $a) => [
            'status' => 'paid',
            'approved_at' => now(),
            'approved_by' => 1,
        ]);
    }
}
