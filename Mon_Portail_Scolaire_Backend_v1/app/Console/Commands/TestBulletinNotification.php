<?php

namespace App\Console\Commands;

use App\Models\Bulletin;
use App\Models\User;
use App\Models\Eleve;
use Illuminate\Console\Command;

class TestBulletinNotification extends Command
{
    protected $signature = 'test:bulletin-notification';
    protected $description = 'Créer un bulletin test et le publier pour tester les notifications';

    public function handle()
    {
        // Utiliser un élève existant ou créer des données minimales
        $eleve = Eleve::first();
        
        if (!$eleve) {
            $this->error('Aucun élève trouvé dans la base de données.');
            $this->info('Créez d\'abord un élève via l\'interface d\'administration.');
            return 1;
        }

        // Créer un bulletin test
        $bulletin = Bulletin::create([
            'periode' => 'trimestre_1',
            'annee_scolaire' => '2024-2025',
            'moyenne_generale' => 15.5,
            'mention' => 'Bien',
            'rang' => 5,
            'total_eleves' => 30,
            'publie' => false,
            'appreciation' => 'Bon travail général',
            'eleve_id' => $eleve->id
        ]);

        $this->info("Bulletin créé avec l'ID: {$bulletin->id} pour l'élève: {$eleve->user->full_name}");
        
        // Publier le bulletin (ceci devrait déclencher la notification)
        $bulletin->update(['publie' => true]);
        
        $this->info('Bulletin publié ! Notification envoyée.');
        $this->info('Vérifiez les logs pour voir l\'e-mail : storage/logs/laravel.log');
        
        return 0;
    }
}