<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexHealthProfessionalRequest extends FormRequest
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
            'cep' => 'nullable|string|max:255|required_without_all:latitude,longitude',
            'state' => 'nullable|string|max:255|required_with:cep|required_without_all:latitude,longitude',
            'city' => 'nullable|string|max:255|required_with:cep|required_without_all:latitude,longitude',
            'latitude' => 'nullable|numeric|required_with:longitude|required_without_all:cep,state,city',
            'longitude' => 'nullable|numeric|required_with:latitude|required_without_all:cep,state,city',
        ];
    }

    public function messages(): array
    {
        return [
            'cep.required_without_all' => 'O campo CEP é obrigatório quando latitude e longitude não são fornecidos.',
            'state.required_with' => 'O campo estado é obrigatório quando o CEP é fornecido.',
            'state.required_without_all' => 'O campo estado é obrigatório quando latitude e longitude não são fornecidos.',
            'city.required_with' => 'O campo cidade é obrigatório quando o CEP é fornecido.',
            'city.required_without_all' => 'O campo cidade é obrigatório quando latitude e longitude não são fornecidos.',
            'latitude.required_with' => 'O campo latitude é obrigatório quando a longitude é fornecida.',
            'latitude.required_without_all' => 'O campo latitude é obrigatório quando CEP, estado e cidade não são fornecidos.',
            'longitude.required_with' => 'O campo longitude é obrigatório quando a latitude é fornecida.',
            'longitude.required_without_all' => 'O campo longitude é obrigatório quando CEP, estado e cidade não são fornecidos.',
        ];
    }
}
