<?php

namespace App\Listeners;

use App\Events\NotificationCreated;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendNotificationToChannel implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Le nombre de fois que le job peut être tenté
     */
    public int $tries = 3;

    /**
     * Le nombre de secondes avant le timeout
     */
    public int $timeout = 30;

    /**
     * Créer le listener
     */
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Gérer l'événement
     */
    public function handle(NotificationCreated $event): void
    {
        $notification = $event->notification;

        Log::info('SendNotificationToChannel : Début traitement', [
            'notification_id' => $notification->id,
            'channel' => $notification->channel,
            'user_id' => $notification->user_id,
        ]);

        try {
            // Envoyer la notification via le canal approprié
            $this->notificationService->sendViaChannel($notification);

            Log::info('SendNotificationToChannel : Envoi réussi', [
                'notification_id' => $notification->id,
                'channel' => $notification->channel,
            ]);
        } catch (\Exception $e) {
            Log::error('SendNotificationToChannel : Erreur envoi', [
                'notification_id' => $notification->id,
                'channel' => $notification->channel,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Si l'envoi échoue après tous les essais, on peut :
            // - Marquer la notification comme "failed"
            // - Envoyer une alerte
            // - Réessayer plus tard

            // Pour l'instant, on logue juste l'erreur
            throw $e; // Laravel réessaiera automatiquement
        }
    }

    /**
     * Gérer l'échec du job après tous les essais
     */
    public function failed(NotificationCreated $event, \Throwable $exception): void
    {
        Log::critical('SendNotificationToChannel : Échec définitif après tous les essais', [
            'notification_id' => $event->notification->id,
            'channel' => $event->notification->channel,
            'error' => $exception->getMessage(),
        ]);

        // TODO: Envoyer une alerte aux admins
        // TODO: Marquer la notification avec un statut "failed"
    }
}
