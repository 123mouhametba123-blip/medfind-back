<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
        ];

        // À la création, il faut aussi choisir le médicament
        if ($this->isMethod('post')) {
            $rules['medicine_id'] = ['required', 'exists:medicines,id'];
        }

        return $rules;
    }
}
