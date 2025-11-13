<?php

namespace App\Http\Requests;

use App\Enums\NotificationChannel;
use App\Enums\NotificationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetNotificationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'is_read' => ['sometimes', 'boolean'],
            'type' => ['sometimes', 'string', Rule::in(NotificationType::values())],
            'channel' => ['sometimes', 'string', Rule::in(NotificationChannel::values())],
        ];
    }

    /**
     * Récupérer les filtres validés
     */
    public function filters(): array
    {
        return $this->only(['is_read', 'type', 'channel']);
    }

    /**
     * Récupérer le nombre d'éléments par page
     */
    public function perPage(): int
    {
        return $this->input('per_page', 15);
    }
}
