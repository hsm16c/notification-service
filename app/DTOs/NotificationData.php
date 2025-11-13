<?php

namespace App\DTOs;

use App\Enums\NotificationChannel;
use App\Enums\NotificationType;

class NotificationData
{
    public function __construct(
        public readonly int $userId,
        public readonly NotificationType $type,
        public readonly NotificationChannel $channel,
        public readonly string $title,
        public readonly string $content,
        public readonly ?string $senderId = null,
        public readonly ?array $meta = null,
    ) {}

    /**
     * Créer depuis un array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            type: NotificationType::from($data['type']),
            channel: NotificationChannel::from($data['channel'] ?? 'in_app'),
            title: $data['title'],
            content: $data['content'],
            senderId: $data['sender_id'] ?? null,
            meta: $data['meta'] ?? null,
        );
    }

    /**
     * Convertir en array pour la base de données
     */
    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'type' => $this->type->value,
            'channel' => $this->channel->value,
            'title' => $this->title,
            'content' => $this->content,
            'sender_id' => $this->senderId,
            'meta' => $this->meta,
        ];
    }
}
