<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case IN_APP = 'in_app';
    case EMAIL = 'email';
    case PUSH = 'push';
    case SMS = 'sms';

    public function label(): string
    {
        return match($this) {
            self::IN_APP => 'In-App',
            self::EMAIL => 'Email',
            self::PUSH => 'Push Notification',
            self::SMS => 'SMS',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
