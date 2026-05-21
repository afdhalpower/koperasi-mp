<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'agenda' => ['nullable', 'string'],
            'minutes' => ['nullable', 'string'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul rapat',
            'date' => 'tanggal',
            'location' => 'lokasi',
            'agenda' => 'agenda',
            'minutes' => 'notulen',
            'status' => 'status',
        ];
    }
}
