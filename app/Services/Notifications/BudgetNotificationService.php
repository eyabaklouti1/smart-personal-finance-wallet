<?php

namespace App\Services\Notifications;

use App\Enums\OrigineTransaction;
use App\Enums\TypeTransaction;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BudgetDepasseNotification;
use App\Services\BudgetService;
use Brick\Math\BigDecimal;
use Carbon\CarbonImmutable;

class BudgetNotificationService
{
    public function __construct(
        private readonly BudgetService $budgetService
    ) {}

    /**
     * Retourner les budgets actuellement dépassés.
     *
     * Cette méthode doit être appelée avant et après
     * une modification des transactions.
     */
    public function exceededBudgetIds(User $user): array
    {
        $ids = [];

        $budgets = $user->budgets()->get();

        foreach ($budgets as $budget) {
            $indicators = $this->budgetService
                ->indicators($budget);

            if ($indicators['est_depasse']) {
                $ids[] = (int) $budget->id;
            }
        }

        return $ids;
    }

    /**
     * Notifier les budgets qui viennent
     * de passer à l'état dépassé.
     */
    public function notifyNewExceedances(
        User $user,
        array $beforeIds
    ): void {
        $budgets = $user->budgets()
            ->with('categorie')
            ->get();

        foreach ($budgets as $budget) {
            if (in_array(
                (int) $budget->id,
                $beforeIds,
                true
            )) {
                continue;
            }

            $indicators = $this->budgetService
                ->indicators($budget);

            if (!$indicators['est_depasse']) {
                continue;
            }

            $nomBudget = $budget->categorie?->nom
                ?? 'Budget '.$budget->id;

            $user->notify(
                new BudgetDepasseNotification(
                    (int) $budget->id,
                    $nomBudget
                )
            );
        }
    }
}
