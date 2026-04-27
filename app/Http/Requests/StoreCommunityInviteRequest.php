<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommunityInviteRequest extends FormRequest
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
            'invitee_id' => 'required|uuid|exists:guardians,id'
        ];
    }

    public function messages(): array
    {
        return [
            'invitee_id.required' => 'The invitee_id field is required.',
            'invitee_id.uuid' => 'The invitee_id must be an uuid.',
            'invitee_id.exists' => 'The specified invitee_id does not exist.'
        ];
    }
}
