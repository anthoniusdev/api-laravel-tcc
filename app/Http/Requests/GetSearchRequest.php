<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetSearchRequest extends FormRequest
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
            'query' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => 'O campo "query" é obrigatório',
            'query.string' => 'O campo "query" deve ser uma string'
        ];
    }
}
