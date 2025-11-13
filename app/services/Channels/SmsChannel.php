<?php

namespace App\Services\Channels;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    /**
     * Envoyer un SMS
     */
    public function send(Notification $notification): void
    {
        try {
            Log::info('SmsChannel : Envoi SMS', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'content' => $notification->content,
            ]);

            // TODO Phase 3 : Intégrer Twilio ou Vonage
            // $this->sendViaTwilio($notification);

            // Simulation pour le moment
            Log::info('SmsChannel : SMS envoyé (simulé)', [
                'notification_id' => $notification->id,
            ]);

        } catch (\Exception $e) {
            Log::error('SmsChannel : Erreur envoi SMS', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
