<?php

namespace Database\Seeders;

use App\Models\CooperativeSetting;
use Illuminate\Database\Seeder;

class CooperativeSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'cooperative_name' => 'Koperasi Merah Putih',
            'cooperative_address' => 'Jl. Merdeka No. 1, Jakarta',
            'cooperative_phone' => '021-12345678',
            'saving_pokok_amount' => '50000',
            'saving_wajib_amount' => '25000',
            'loan_max_tenor' => '36',
            'loan_max_interest' => '24',
            'shu_rate' => '5',
        ];

        foreach ($settings as $key => $value) {
            CooperativeSetting::set($key, $value);
        }
    }
}
