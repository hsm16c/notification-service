<?php

namespace App\Enums;

enum NotificationType: string
{
    case MESSAGE = 'message';
    case CALL = 'call';
    case MEDIA = 'media';
    case SYSTEM = 'system';

    public function label(): string
    {
        return match($this) {
            self::MESSAGE => 'Message',
            self::CALL => 'Appel',
            self::MEDIA => 'Média',
            self::SYSTEM => 'Système',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
