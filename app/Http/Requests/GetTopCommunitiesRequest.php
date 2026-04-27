<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetTopCommunitiesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->guardian !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'quantity' => 'nullable|numeric'
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.nullable' => 'The quantity field is optional.',
            'quantity.numeric' => 'The quantity field must be a number.',
        ];
    }
}
