<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_read' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'is_read.boolean' => 'Le statut de lecture doit être vrai ou faux',
        ];
    }
}
