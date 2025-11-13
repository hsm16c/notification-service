<?php

namespace App\Http\Controllers;

use App\DTOs\NotificationData;
use App\Http\Requests\CreateNotificationRequest;
use App\Http\Requests\GetNotificationsRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Http\Resources\NotificationCollection;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Récupérer toutes les notifications d'un utilisateur
     *
     * @group Notifications
     * @queryParam user_id required L'ID de l'utilisateur. Example: 1
     * @queryParam page Numéro de page. Example: 1
     * @queryParam per_page Nombre d'éléments par page. Example: 15
     * @queryParam is_read Filtrer par statut de lecture. Example: false
     * @queryParam type Filtrer par type. Example: message
     * @queryParam channel Filtrer par canal. Example: in_app
     */
    public function index(GetNotificationsRequest $request): JsonResponse
    {
        $userId = $request->input('user_id');
        $perPage = $request->perPage();
        $filters = $request->filters();

        $notifications = $this->notificationService->getUserNotifications(
            $userId,
            $perPage,
            $filters
        );

        return response()->json([
            'success' => true,
            'data' => new NotificationCollection($notifications),
        ]);
    }

    /**
     * Créer une nouvelle notification
     *
     * @group Notifications
     * @bodyParam user_id integer required L'ID de l'utilisateur. Example: 1
     * @bodyParam type string required Type de notification (message, call, media, system). Example: message
     * @bodyParam channel string Canal de notification (in_app, email, push, sms). Example: in_app
     * @bodyParam title string required Titre de la notification. Example: Nouveau message
     * @bodyParam content string required Contenu de la notification. Example: Vous avez reçu un nouveau message
     * @bodyParam sender_id string ID de l'expéditeur. Example: user_123
     * @bodyParam meta array Métadonnées supplémentaires. Example: {"message_id": "msg_456"}
     */
    public function store(CreateNotificationRequest $request): JsonResponse
    {
        try {
            $notificationData = NotificationData::fromArray($request->validated());
            $notification = $this->notificationService->createNotification($notificationData);

            return response()->json([
                'success' => true,
                'message' => 'Notification créée avec succès',
                'data' => new NotificationResource($notification),
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la notification',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Afficher une notification spécifique
     *
     * @group Notifications
     * @urlParam id required L'ID de la notification. Example: 9d4e8e90-1234-5678-9abc-def012345678
     */
    public function show(string $id): JsonResponse
    {
        $notification = $this->notificationService->getUserNotifications(
            userId: request()->input('user_id'),
            perPage: 1,
            filters: []
        )->firstWhere('id', $id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification non trouvée',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'data' => new NotificationResource($notification),
        ]);
    }

    /**
     * Mettre à jour une notification (marquer comme lue/non lue)
     *
     * @group Notifications
     * @urlParam id required L'ID de la notification. Example: 9d4e8e90-1234-5678-9abc-def012345678
     * @bodyParam is_read boolean Statut de lecture. Example: true
     */
    public function update(UpdateNotificationRequest $request, string $id): JsonResponse
    {
        $userId = $request->input('user_id');

        if ($request->has('is_read') && $request->is_read) {
            $success = $this->notificationService->markAsRead($id, $userId);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Aucune mise à jour spécifiée',
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$success) {
            return response()->json([
                'success' => false,
                'message' => 'Notification non trouvée ou non autorisée',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification mise à jour avec succès',
        ]);
    }

    /**
     * Supprimer une notification
     *
     * @group Notifications
     * @urlParam id required L'ID de la notification. Example: 9d4e8e90-1234-5678-9abc-def012345678
     */
    public function destroy(string $id): JsonResponse
    {
        $userId = request()->input('user_id');
        $success = $this->notificationService->deleteNotification($id, $userId);

        if (!$success) {
            return response()->json([
                'success' => false,
                'message' => 'Notification non trouvée ou non autorisée',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification supprimée avec succès',
        ], Response::HTTP_NO_CONTENT);
    }

    /**
     * Récupérer les notifications non lues
     *
     * @group Notifications
     * @queryParam user_id required L'ID de l'utilisateur. Example: 1
     */
    public function unread(): JsonResponse
    {
        $userId = request()->input('user_id');
        $notifications = $this->notificationService->getUnreadNotifications($userId);

        return response()->json([
            'success' => true,
            'data' => NotificationResource::collection($notifications),
            'meta' => [
                'count' => $notifications->count(),
            ],
        ]);
    }

    /**
     * Compter les notifications non lues
     *
     * @group Notifications
     * @queryParam user_id required L'ID de l'utilisateur. Example: 1
     */
    public function unreadCount(): JsonResponse
    {
        $userId = request()->input('user_id');
        $count = $this->notificationService->getUnreadCount($userId);

        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $count,
            ],
        ]);
    }

    /**
     * Marquer toutes les notifications comme lues
     *
     * @group Notifications
     * @bodyParam user_id integer required L'ID de l'utilisateur. Example: 1
     */
    public function markAllAsRead(): JsonResponse
    {
        $userId = request()->input('user_id');
        $count = $this->notificationService->markAllAsRead($userId);

        return response()->json([
            'success' => true,
            'message' => "{$count} notification(s) marquée(s) comme lue(s)",
            'data' => [
                'updated_count' => $count,
            ],
        ]);
    }

    /**
     * Supprimer toutes les notifications lues
     *
     * @group Notifications
     * @queryParam user_id required L'ID de l'utilisateur. Example: 1
     */
    public function deleteRead(): JsonResponse
    {
        $userId = request()->input('user_id');
        $count = $this->notificationService->deleteReadNotifications($userId);

        return response()->json([
            'success' => true,
            'message' => "{$count} notification(s) supprimée(s)",
            'data' => [
                'deleted_count' => $count,
            ],
        ]);
    }

    /**
     * Récupérer les statistiques des notifications
     *
     * @group Notifications
     * @queryParam user_id required L'ID de l'utilisateur. Example: 1
     */
    public function stats(): JsonResponse
    {
        $userId = request()->input('user_id');
        $stats = $this->notificationService->getUserStats($userId);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
