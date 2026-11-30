<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DepenseInhabituelleNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $transactionId,
        public float $montant
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'depense_inhabituelle',

            'titre' => 'Dépense inhabituelle détectée',

            'message' =>
                'Une dépense inhabituelle de '
                . number_format($this->montant, 3, ',', ' ')
                . ' DT a été détectée dans vos transactions.',

            'transaction_id' => $this->transactionId,
        ];
    }
}
