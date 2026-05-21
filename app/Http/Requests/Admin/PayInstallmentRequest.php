<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PayInstallmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_at' => ['required', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'amount' => 'jumlah bayar',
            'paid_at' => 'tanggal bayar',
        ];
    }
}
