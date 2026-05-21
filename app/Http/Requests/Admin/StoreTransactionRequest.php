<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'member_id' => ['nullable', 'exists:members,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'jenis transaksi',
            'category' => 'kategori',
            'amount' => 'jumlah',
            'date' => 'tanggal',
            'description' => 'deskripsi',
            'member_id' => 'anggota terkait',
        ];
    }
}
