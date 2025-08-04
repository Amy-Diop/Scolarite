<?php

namespace App\Observers;

use App\Jobs\EnvoyerNotificationBulletin;
use App\Models\Bulletin;

class BulletinObserver
{
    public function updated(Bulletin $bulletin): void
    {
        // Vérifier si le bulletin vient d'être publié
        if ($bulletin->isDirty('publie') && $bulletin->publie) {
            EnvoyerNotificationBulletin::dispatch($bulletin);
        }
    }
}