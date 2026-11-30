<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouvelleInscriptionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $userId,
        public string $nomUtilisateur
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'nouvelle_inscription',
            'titre' => 'Nouvelle inscription',
            'message' => 'Un nouvel utilisateur s’est inscrit : '
                . $this->nomUtilisateur . '.',
            'user_id' => $this->userId,
        ];
    }
}
