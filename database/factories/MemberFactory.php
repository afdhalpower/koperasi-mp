<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        static $number = 1;

        return [
            'member_number' => 'AGT-' . str_pad($number++, 4, '0', STR_PAD_LEFT),
            'name' => fake()->name('id_ID'),
            'nik' => fake()->unique()->numerify('################'),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'email' => fake()->unique()->safeEmail(),
            'birth_date' => fake()->date('Y-m-d', '2000-12-31'),
            'birth_place' => fake()->city(),
            'gender' => fake()->randomElement(['male', 'female']),
            'occupation' => fake()->randomElement(['Karyawan Swasta', 'Wirausaha', 'PNS', 'Ibu Rumah Tangga', 'Buruh', 'Petani', 'Guru', 'Lainnya']),
            'join_date' => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
