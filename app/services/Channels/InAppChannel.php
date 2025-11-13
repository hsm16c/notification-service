<?php

namespace App\Services\Channels;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class InAppChannel
{
    /**
     * Envoyer la notification In-App
     * (déjà stockée en base, rien de plus à faire pour l'instant)
     */
    public function send(Notification $notification): void
    {
        Log::info('InAppChannel : Notification disponible en base', [
            'notification_id' => $notification->id,
            'user_id' => $notification->user_id,
            'title' => $notification->title,
        ]);

        // La notification est déjà en base de données
        // Plus tard : On pourra broadcaster via WebSocket pour temps réel

        // TODO Phase 4 : Broadcasting temps réel
        // broadcast(new NotificationCreated($notification))
        //     ->toOthers();
    }
}
