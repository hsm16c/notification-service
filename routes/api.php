<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Notification Service
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Routes pour les notifications
    Route::prefix('notifications')->group(function () {

        // CRUD de base
        Route::get('/', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::post('/', [NotificationController::class, 'store'])
            ->name('notifications.store');

        Route::get('/{id}', [NotificationController::class, 'show'])
            ->name('notifications.show');

        Route::put('/{id}', [NotificationController::class, 'update'])
            ->name('notifications.update');

        Route::delete('/{id}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        // Routes spécifiques
        Route::get('/user/unread', [NotificationController::class, 'unread'])
            ->name('notifications.unread');

        Route::get('/user/unread-count', [NotificationController::class, 'unreadCount'])
            ->name('notifications.unread-count');

        Route::post('/user/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        Route::delete('/user/delete-read', [NotificationController::class, 'deleteRead'])
            ->name('notifications.delete-read');

        Route::get('/user/stats', [NotificationController::class, 'stats'])
            ->name('notifications.stats');
    });
});

// Route de healthcheck
Route::get('/health', function () {
    return response()->json([
        'service' => 'Notification Service',
        'status' => 'healthy',
        'timestamp' => now()->toIso8601String(),
    ]);
});
