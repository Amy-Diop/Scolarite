<?php

namespace App\Jobs;

use App\Mail\BulletinDisponible;
use App\Models\Bulletin;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class EnvoyerNotificationBulletin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Bulletin $bulletin
    ) {}

    public function handle(): void
    {
        $eleve = $this->bulletin->eleve;
        $user = $eleve->user;

        // Créer la notification dans la base
        Notification::creerNotification(
            $user->id,
            'Nouveau bulletin disponible',
            "Votre bulletin pour la période {$this->bulletin->periode_libelle} est maintenant disponible.",
            'bulletin',
            'normale',
            null,
            ['bulletin_id' => $this->bulletin->id],
            '/bulletins/' . $this->bulletin->id
        );

        // Envoyer l'e-mail
        Mail::to($user->email)->send(new BulletinDisponible($this->bulletin, $user));
    }
}