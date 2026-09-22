<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchHealthProfessionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'query' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => 'O campo query e obrigatorio.',
            'query.string' => 'O campo query deve ser uma string.',
            'query.max' => 'O campo query deve ter no maximo 255 caracteres.',
        ];
    }
}
