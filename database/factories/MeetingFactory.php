<?php

namespace Database\Factories;

use App\Models\Meeting;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeetingFactory extends Factory
{
    protected $model = Meeting::class;

    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'Rapat Anggota Tahunan',
                'Rapat Pengurus',
                'Rapat Evaluasi Program',
                'Rapat Persiapan SHU',
                'Rapat Pembahasan Pinjaman',
                'Sosialisasi Produk Baru',
                'Rapat Koordinasi UMKM',
            ]),
            'date' => fake()->dateTimeBetween('-6 months', '+3 months')->format('Y-m-d'),
            'location' => fake()->randomElement(['Kantor Koperasi', 'Balai RW', 'Aula Kelurahan', 'Ruang Serbaguna']),
            'agenda' => fake()->paragraphs(2, true),
            'minutes' => fake()->optional()->paragraphs(3, true),
            'status' => fake()->randomElement(['scheduled', 'completed', 'completed', 'cancelled']),
        ];
    }
}
