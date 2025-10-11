<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommunityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->guardian() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:communities,name',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The community name is required.',
            'name.string' => 'The community name must be a string.',
            'name.max' => 'The community name may not be greater than 255 characters.',
            'name.unique' => 'The community name has already been taken.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 1000 characters.',
            'image.image' => 'The file must be an image.',
            'image.max' => 'The image may not be greater than 2MB.',
        ];
    }
}
