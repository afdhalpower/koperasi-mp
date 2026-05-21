<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_number' => ['required', 'string', 'unique:members,member_number'],
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', 'unique:members,nik'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'birth_date' => ['nullable', 'date'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'join_date' => ['required', 'date'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'member_number' => 'nomor anggota',
            'name' => 'nama',
            'nik' => 'NIK',
            'phone' => 'telepon',
            'address' => 'alamat',
            'email' => 'email',
            'birth_date' => 'tanggal lahir',
            'birth_place' => 'tempat lahir',
            'gender' => 'jenis kelamin',
            'occupation' => 'pekerjaan',
            'join_date' => 'tanggal bergabung',
            'status' => 'status',
            'notes' => 'catatan',
        ];
    }
}
