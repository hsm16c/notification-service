<?php

namespace App\Providers;

use App\Events\NotificationCreated;
use App\Listeners\SendNotificationToChannel;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Les mappings événement => listener de l'application
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        NotificationCreated::class => [
            SendNotificationToChannel::class,
        ],
    ];

    /**
     * Enregistrer les services
     */
    public function boot(): void
    {
        //
    }

    /**
     * Déterminer si les événements et listeners doivent être découverts automatiquement
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
