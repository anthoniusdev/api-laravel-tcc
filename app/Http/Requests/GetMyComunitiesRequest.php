<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetMyComunitiesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page' => 'integer|min:1',
            'limit' => 'integer|min:10|max:100',
            'search' => 'string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'page.integer' => 'Page deve ser um número inteiro.',
            'page.min' => 'Page deve ser pelo menos 1.',
            'limit.integer' => 'The limit must be an integer.',
            'limit.min' => 'The limit must be at least 10.',
            'limit.max' => 'The limit must not exceed 100.',
            'search.string' => 'Search deve ser uma string.',
            'search.max' => 'Search deve ter no máximo 255 caracteres.',
        ];
    }
}
