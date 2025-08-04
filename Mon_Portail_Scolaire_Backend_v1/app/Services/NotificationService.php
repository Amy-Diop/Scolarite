<?php

namespace App\Services;

use App\Jobs\EnvoyerNotificationBulletin;
use App\Models\Bulletin;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function notifierBulletinDisponible(Bulletin $bulletin): void
    {
        EnvoyerNotificationBulletin::dispatch($bulletin);
    }

    public function notifierTousLesParents(string $titre, string $message, string $type = 'info'): void
    {
        $parents = User::where('role', 'eleve')->get();
        
        foreach ($parents as $parent) {
            Notification::creerNotification(
                $parent->id,
                $titre,
                $message,
                $type
            );
        }
    }
}