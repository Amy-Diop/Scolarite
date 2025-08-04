<?php

namespace App\Console\Commands;

use App\Models\Bulletin;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class TestNotificationBulletin extends Command
{
    protected $signature = 'test:notification-bulletin {bulletin_id}';
    protected $description = 'Tester l\'envoi de notification pour un bulletin';

    public function handle(NotificationService $notificationService)
    {
        $bulletinId = $this->argument('bulletin_id');
        $bulletin = Bulletin::find($bulletinId);
        
        if (!$bulletin) {
            $this->error("Bulletin avec l'ID {$bulletinId} introuvable.");
            return 1;
        }
        
        $this->info("Envoi de la notification pour le bulletin ID: {$bulletinId}");
        $notificationService->notifierBulletinDisponible($bulletin);
        $this->info('Notification envoyée avec succès!');
        
        return 0;
    }
}
