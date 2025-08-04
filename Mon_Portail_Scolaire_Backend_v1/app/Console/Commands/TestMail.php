<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature = 'test:mail {email}';
    protected $description = 'Tester l\'envoi d\'e-mail';

    public function handle()
    {
        $email = $this->argument('email');
        
        try {
            Mail::raw('Test e-mail du portail scolaire', function ($message) use ($email) {
                $message->to($email)->subject('Test e-mail');
            });
            
            $this->info("E-mail de test envoyé à {$email}");
        } catch (\Exception $e) {
            $this->error("Erreur : " . $e->getMessage());
        }
    }
}