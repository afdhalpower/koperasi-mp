<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSavingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id' => ['required', 'exists:members,id'],
            'type' => ['required', 'in:pokok,wajib,sukarela'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'member_id' => 'anggota',
            'type' => 'jenis simpanan',
            'amount' => 'jumlah',
            'date' => 'tanggal',
            'notes' => 'catatan',
        ];
    }
}
