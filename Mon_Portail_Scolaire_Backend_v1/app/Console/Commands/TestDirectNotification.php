<?php

namespace App\Console\Commands;

use App\Jobs\EnvoyerNotificationBulletin;
use App\Models\Bulletin;
use Illuminate\Console\Command;

class TestDirectNotification extends Command
{
    protected $signature = 'test:direct-notification';
    protected $description = 'Test direct de la notification sans observer';

    public function handle()
    {
        $bulletin = Bulletin::latest()->first();
        
        if (!$bulletin) {
            $this->error('Aucun bulletin trouvé.');
            return 1;
        }

        $this->info("Test avec le bulletin ID: {$bulletin->id}");
        
        // Appel direct du job
        $job = new EnvoyerNotificationBulletin($bulletin);
        $job->handle();
        
        $this->info('Notification envoyée directement !');
        $this->info('Vérifiez les logs : storage/logs/laravel.log');
        
        return 0;
    }
}