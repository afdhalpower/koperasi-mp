<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeetingDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meeting_id' => ['required', 'exists:meetings,id'],
            'decision' => ['required', 'string'],
            'pic' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,done'],
        ];
    }

    public function attributes(): array
    {
        return [
            'meeting_id' => 'rapat',
            'decision' => 'keputusan',
            'pic' => 'penanggung jawab',
            'deadline' => 'deadline',
            'status' => 'status',
        ];
    }
}
