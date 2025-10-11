<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuardianRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|string|email|max:255|unique:users,email',
                'phone' => 'required|string|max:15|unique:guardians,phone',
                'password' => 'required|string|min:8|confirmed',
                'photo_profile' => 'nullable|image|max:2048',
        ];
    }

    /**
     * Get the custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
                'first_name.required' => 'O campo nome é obrigatório.',
                'last_name.required' => 'O campo sobrenome é obrigatório.',
                'username.required' => 'O campo usuário é obrigatório.',
                'username.unique' => 'Este nome de usuário já está em uso.',
                'email.required' => 'O campo e-mail é obrigatório.',
                'email.email' => 'O e-mail deve ser válido.',
                'email.unique' => 'Este e-mail já está em uso.',
                'phone.required' => 'O campo telefone é obrigatório.',
                'phone.unique' => 'Este telefone já está em uso.',
                'password.required' => 'O campo senha é obrigatório.',
                'password.min' => 'A senha deve ter no mínimo :min caracteres.',
                'password.confirmed' => 'A confirmação da senha não confere.',
                'photo_profile.image' => 'A foto de perfil deve ser uma imagem.',
                'photo_profile.max' => 'A foto de perfil não pode ser maior que :max kilobytes.',
        ];
    }
}
