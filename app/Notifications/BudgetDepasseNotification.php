<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BudgetDepasseNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $budgetId,
        public string $nomBudget
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'budget_depasse',
            'titre' => 'Budget dépassé',
            'message' => 'Vous avez dépassé votre budget : '
                . $this->nomBudget . '.',
            'budget_id' => $this->budgetId,
        ];
    }
}
