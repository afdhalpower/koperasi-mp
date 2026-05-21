<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['income', 'expense']);

        $incomeCategories = ['Simpanan Pokok', 'Simpanan Wajib', 'Angsuran Pinjaman', 'Bunga Pinjaman', 'Donasi', 'Lain-lain'];
        $expenseCategories = ['Listrik', 'Air', 'ATK', 'Transportasi', 'Konsumsi', 'Perawatan', 'Sewa', 'Lain-lain'];

        return [
            'type' => $type,
            'category' => fake()->randomElement($type === 'income' ? $incomeCategories : $expenseCategories),
            'amount' => fake()->randomFloat(2, 10000, 5000000),
            'date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'description' => fake()->sentence(),
        ];
    }
}
