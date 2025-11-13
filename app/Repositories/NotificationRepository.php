<?php

namespace App\Repositories;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class NotificationRepository
{
    public function __construct(
        protected Notification $model
    ) {}

    /**
     * Créer une nouvelle notification
     */
    public function create(array $data): Notification
    {
        return $this->model->create($data);
    }

    /**
     * Trouver une notification par ID
     */
    public function findById(string $id): ?Notification
    {
        return $this->model->find($id);
    }

    /**
     * Récupérer toutes les notifications d'un utilisateur (paginées)
     */
    public function getUserNotifications(
        int $userId,
        int $perPage = 15,
        array $filters = []
    ): LengthAwarePaginator {
        $query = $this->model->forUser($userId)
            ->orderBy('created_at', 'desc');

        // Appliquer les filtres
        if (isset($filters['is_read'])) {
            $query->where('is_read', $filters['is_read']);
        }

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }

        if (isset($filters['channel'])) {
            $query->where('channel', $filters['channel']);
        }

        return $query->paginate($perPage);
    }

    /**
     * Récupérer les notifications non lues d'un utilisateur
     */
    public function getUnreadNotifications(int $userId): Collection
    {
        return $this->model->forUser($userId)
            ->unread()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Compter les notifications non lues
     */
    public function countUnread(int $userId): int
    {
        return $this->model->forUser($userId)
            ->unread()
            ->count();
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(string $id): bool
    {
        $notification = $this->findById($id);
        return $notification ? $notification->markAsRead() : false;
    }

    /**
     * Marquer toutes les notifications d'un utilisateur comme lues
     */
    public function markAllAsRead(int $userId): int
    {
        return $this->model->forUser($userId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Supprimer une notification
     */
    public function delete(string $id): bool
    {
        $notification = $this->findById($id);
        return $notification ? $notification->delete() : false;
    }

    /**
     * Supprimer toutes les notifications lues d'un utilisateur
     */
    public function deleteReadNotifications(int $userId): int
    {
        return $this->model->forUser($userId)
            ->read()
            ->delete();
    }

    /**
     * Récupérer les statistiques des notifications
     */
    public function getUserStats(int $userId): array
    {
        $stats = $this->model->forUser($userId)
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) as unread'),
                DB::raw('SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) as read')
            )
            ->first();

        return [
            'total' => $stats->total ?? 0,
            'unread' => $stats->unread ?? 0,
            'read' => $stats->read ?? 0,
        ];
    }

    /**
     * Nettoyer les anciennes notifications (> X jours)
     */
    public function cleanOldNotifications(int $days = 30): int
    {
        return $this->model
            ->where('created_at', '<', now()->subDays($days))
            ->where('is_read', true)
            ->forceDelete();
    }
}
