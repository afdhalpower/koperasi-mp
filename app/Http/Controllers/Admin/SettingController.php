<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\CooperativeSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            'cooperative_name' => CooperativeSetting::get('cooperative_name', 'Koperasi Merah Putih'),
            'cooperative_address' => CooperativeSetting::get('cooperative_address', ''),
            'cooperative_phone' => CooperativeSetting::get('cooperative_phone', ''),
            'saving_pokok_amount' => CooperativeSetting::get('saving_pokok_amount', '100000'),
            'saving_wajib_amount' => CooperativeSetting::get('saving_wajib_amount', '25000'),
            'loan_max_tenor' => CooperativeSetting::get('loan_max_tenor', '36'),
            'loan_max_interest' => CooperativeSetting::get('loan_max_interest', '24'),
            'shu_rate' => CooperativeSetting::get('shu_rate', '8.2'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        foreach ($request->validated('settings') as $setting) {
            CooperativeSetting::set($setting['key'], $setting['value']);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
