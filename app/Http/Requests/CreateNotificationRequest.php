<?php

namespace App\Http\Requests;

use App\Enums\NotificationChannel;
use App\Enums\NotificationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateNotificationRequest extends FormRequest
{
    /**
     * Autorisation (à adapter selon votre système d'auth)
     */
    public function authorize(): bool
    {
        return true; // TODO: Ajouter logique d'autorisation
    }

    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', Rule::in(NotificationType::values())],
            'channel' => ['sometimes', 'string', Rule::in(NotificationChannel::values())],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:1000'],
            'sender_id' => ['nullable', 'string', 'max:255'],
            'meta' => ['nullable', 'array'],
        ];
    }

    /**
     * Messages de validation personnalisés
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'L\'identifiant utilisateur est requis',
            'user_id.integer' => 'L\'identifiant utilisateur doit être un nombre',
            'type.required' => 'Le type de notification est requis',
            'type.in' => 'Le type de notification doit être : ' . implode(', ', NotificationType::values()),
            'channel.in' => 'Le canal doit être : ' . implode(', ', NotificationChannel::values()),
            'title.required' => 'Le titre est requis',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères',
            'content.required' => 'Le contenu est requis',
            'content.max' => 'Le contenu ne peut pas dépasser 1000 caractères',
        ];
    }

    /**
     * Préparer les données pour validation
     */
    protected function prepareForValidation(): void
    {
        // Définir un canal par défaut si non fourni
        if (!$this->has('channel')) {
            $this->merge([
                'channel' => NotificationChannel::IN_APP->value,
            ]);
        }
    }
}
