<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGuardianRequest extends FormRequest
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
        $userId = auth()->id();
        $guardianId = optional(auth()->user()->guardian)->id;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'username' => [
                'sometimes', 'required', 'string', 'max:255',
                Rule::unique('users', 'username')->ignore($userId)
            ],

            'email' => [
                'sometimes', 'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($userId)
            ],

            'phone' => [
                'sometimes', 'required', 'string', 'max:15',
                Rule::unique('guardians', 'phone')->ignore($guardianId)
            ],

            'password' => ['sometimes', 'required', 'string', 'min:8', 'confirmed'],
            'photo_profile' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
