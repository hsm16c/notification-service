<?php

namespace App\Services;

use App\DTOs\NotificationData;
use App\Enums\NotificationChannel;
use App\Events\NotificationCreated;
use App\Models\Notification;
use App\Repositories\NotificationRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function __construct(
        protected NotificationRepository $repository
    ) {}

    /**
     * Créer une nouvelle notification
     */
    public function createNotification(NotificationData $data): Notification
    {
        try {
            // Créer la notification
            $notification = $this->repository->create($data->toArray());

            // Déclencher l'événement pour l'envoi via les canaux
            event(new NotificationCreated($notification));

            Log::info('Notification créée', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'type' => $notification->type,
            ]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Erreur création notification', [
                'error' => $e->getMessage(),
                'data' => $data->toArray(),
            ]);
            throw $e;
        }
    }

    /**
     * Créer plusieurs notifications en masse
     */
    public function createBulkNotifications(array $notificationsData): Collection
    {
        $notifications = collect();

        foreach ($notificationsData as $data) {
            try {
                $notificationData = NotificationData::fromArray($data);
                $notifications->push($this->createNotification($notificationData));
            } catch (\Exception $e) {
                Log::error('Erreur création notification en masse', [
                    'error' => $e->getMessage(),
                    'data' => $data,
                ]);
            }
        }

        return $notifications;
    }

    /**
     * Récupérer les notifications d'un utilisateur
     */
    public function getUserNotifications(
        int $userId,
        int $perPage = 15,
        array $filters = []
    ): LengthAwarePaginator {
        return $this->repository->getUserNotifications($userId, $perPage, $filters);
    }

    /**
     * Récupérer les notifications non lues
     */
    public function getUnreadNotifications(int $userId): Collection
    {
        return $this->repository->getUnreadNotifications($userId);
    }

    /**
     * Compter les non lues
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->repository->countUnread($userId);
    }

    /**
     * Marquer comme lue
     */
    public function markAsRead(string $notificationId, int $userId): bool
    {
        $notification = $this->repository->findById($notificationId);

        if (!$notification || $notification->user_id !== $userId) {
            return false;
        }

        return $this->repository->markAsRead($notificationId);
    }

    /**
     * Marquer toutes comme lues
     */
    public function markAllAsRead(int $userId): int
    {
        return $this->repository->markAllAsRead($userId);
    }

    /**
     * Supprimer une notification
     */
    public function deleteNotification(string $notificationId, int $userId): bool
    {
        $notification = $this->repository->findById($notificationId);

        if (!$notification || $notification->user_id !== $userId) {
            return false;
        }

        return $this->repository->delete($notificationId);
    }

    /**
     * Supprimer les notifications lues
     */
    public function deleteReadNotifications(int $userId): int
    {
        return $this->repository->deleteReadNotifications($userId);
    }

    /**
     * Récupérer les statistiques
     */
    public function getUserStats(int $userId): array
    {
        return $this->repository->getUserStats($userId);
    }

    /**
     * Envoyer une notification via un canal spécifique
     */
    public function sendViaChannel(Notification $notification): void
    {
        $channelClass = $this->getChannelClass($notification->channel);

        if ($channelClass) {
            app($channelClass)->send($notification);
        }
    }

    /**
     * Récupérer la classe du canal
     */
    protected function getChannelClass(string $channel): ?string
    {
        return match ($channel) {
            NotificationChannel::IN_APP->value => \App\Services\Channels\InAppChannel::class,
            NotificationChannel::EMAIL->value => \App\Services\Channels\EmailChannel::class,
            NotificationChannel::PUSH->value => \App\Services\Channels\PushChannel::class,
            NotificationChannel::SMS->value => \App\Services\Channels\SmsChannel::class,
            default => null,
        };
    }
}
