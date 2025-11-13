<?php

namespace App\Services\Channels;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailChannel
{
    /**
     * Envoyer la notification par email
     */
    public function send(Notification $notification): void
    {
        try {
            // TODO: Récupérer l'email de l'utilisateur depuis la BDD
            // Pour l'instant, on simule
            $userEmail = "user_{$notification->user_id}@example.com";

            Log::info('EmailChannel : Envoi email en cours', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'email' => $userEmail,
            ]);

            // Version simple sans Mailable (pour test rapide)
            Mail::raw($notification->content, function ($message) use ($notification, $userEmail) {
                $message->to($userEmail)
                    ->subject($notification->title)
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info('EmailChannel : Email envoyé avec succès', [
                'notification_id' => $notification->id,
                'email' => $userEmail,
            ]);

        } catch (\Exception $e) {
            Log::error('EmailChannel : Erreur envoi email', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage(),
            ]);

            throw $e; // Remonter l'erreur pour que le listener réessaie
        }
    }
}
