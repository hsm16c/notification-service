<?php

namespace App\Services\Channels;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class PushChannel
{
    /**
     * Envoyer une push notification
     */
    public function send(Notification $notification): void
    {
        try {
            Log::info('PushChannel : Envoi push notification', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'title' => $notification->title,
            ]);

            // TODO Phase 3 : Intégrer Firebase Cloud Messaging (FCM)
            // $this->sendViaFCM($notification);

            // Simulation pour le moment
            Log::info('PushChannel : Push notification envoyée (simulée)', [
                'notification_id' => $notification->id,
            ]);

        } catch (\Exception $e) {
            Log::error('PushChannel : Erreur envoi push', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
