<?php

namespace App\Http\Requests;

use App\Models\Community;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommunityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $authUser  = auth()->user();
        if($authUser && $authUser->guardian) {
            $guardian = $authUser->guardian;
            $community = Community::find($this->route('community')->id);
            if($community && $community->admins->contains('guardian_id', $guardian->id)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255|unique:communities,name,' . $this->route('community')->id,
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.sometimes' => 'O campo nome é obrigatório quando fornecido.',
            'name.string' => 'O nome da comunidade deve ser uma string.',
            'name.max' => 'O nome da comunidade não pode ter mais de 255 caracteres.',
            'name.unique' => 'O nome da comunidade já está em uso.',
            'description.string' => 'A descrição deve ser uma string.',
            'description.max' => 'A descrição não pode ter mais de 1000 caracteres.',
            'image.image' => 'O arquivo deve ser uma imagem.',
            'image.max' => 'A imagem não pode ser maior que 2MB.',
        ];
    }
}
