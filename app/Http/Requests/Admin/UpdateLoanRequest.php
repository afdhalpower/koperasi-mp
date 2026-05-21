<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id' => ['required', 'exists:members,id'],
            'amount' => ['required', 'numeric', 'min:100000'],
            'interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_months' => ['required', 'integer', 'min:1', 'max:120'],
            'status' => ['required', 'in:pending,approved,rejected,paid'],
            'purpose' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'member_id' => 'anggota',
            'amount' => 'jumlah pinjaman',
            'interest_rate' => 'bunga (%)',
            'tenor_months' => 'tenor (bulan)',
            'status' => 'status',
            'purpose' => 'tujuan',
        ];
    }
}
