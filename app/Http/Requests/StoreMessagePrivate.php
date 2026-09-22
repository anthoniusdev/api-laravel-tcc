<?php

namespace App\Http\Requests;

use App\Models\Guardian;
use App\Models\HealthProfessional;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessagePrivate extends FormRequest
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
            'receiver_id' => [
                'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail) {
                    $exists = Guardian::query()->whereKey($value)->exists()
                        || HealthProfessional::query()->whereKey($value)->exists()
                        || User::query()
                            ->whereKey($value)
                            ->where(function ($query) {
                                $query->whereHas('guardian')
                                    ->orWhereHas('healthProfessional');
                            })
                            ->exists();

                    if (!$exists) {
                        $fail('O destinatário especificado não existe.');
                    }
                }
            ],
            'content' => 'required_without:attachment|nullable|string|max:2000',
            'attachment' => 'required_without:content|nullable|file|mimes:jpeg,jpg,png,gif,mp4,mov,avi|max:10240',
            'attachment_type' => 'required_with:attachment|in:image,video',
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_id.required' => 'O ID do destinatário é obrigatório.',
            'receiver_id.string' => 'O ID do destinatário deve ser um uuid.',
            'content.required_without' => 'O conteúdo da mensagem é obrigatório quando nenhum anexo é fornecido.',
            'content.string' => 'O conteúdo da mensagem deve ser uma string.',
            'content.max' => 'O conteúdo da mensagem não pode ter mais de 2000 caracteres.',
            'attachment.required_without' => 'Um anexo é obrigatório quando nenhum conteúdo de mensagem é fornecido.',
            'attachment.file' => 'O anexo deve ser um arquivo válido.',
            'attachment.mimes' => 'O anexo deve ser um arquivo do tipo: jpeg, jpg, png, gif, mp4, mov, avi.',
            'attachment.max' => 'O anexo não pode ser maior que 10MB.',
            'attachment_type.required_with' => 'O tipo de anexo é obrigatório quando um anexo é fornecido.',
            'attachment_type.in' => 'O tipo de anexo deve ser "image" ou "video".',
        ];
    }
}
