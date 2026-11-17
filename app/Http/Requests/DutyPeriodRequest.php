<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DutyPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }

    public function messages(): array
    {
        return [
            'ends_at.after' => 'La fin de garde doit être après le début.',
        ];
    }
}
