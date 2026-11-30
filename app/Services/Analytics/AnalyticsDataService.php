<?php

namespace App\Services\Analytics;

use App\Enums\RoleEnum;
use App\Enums\TypeTransaction;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

class AnalyticsDataService
{
    /**
     * Construire les trois datasets nécessaires
     * aux algorithmes de Data Mining.
     */
    public function getDatasets(): array
    {
        // 1. Récupérer les utilisateurs simples.
        $users = User::query()
            ->whereJsonContains(
                'role',
                RoleEnum::UTILISATEUR->value
            )
            ->select([
                'id',
                'revenu_mensuel',
                'solde',
            ])
            ->get();

        // Aucun utilisateur : retourner des datasets vides.
        if ($users->isEmpty()) {
            return [
                'anomalies' => [],
                'segmentation' => [],
                'forecasting' => [],
            ];
        }

        $userIds = $users->pluck('id');

        // 2. Récupérer les transactions manuelles.
        //
        // SoftDeletes exclut automatiquement
        // les transactions supprimées logiquement.

        $transactions = Transaction::query()
            ->whereIn('user_id', $userIds)
            ->manuelles()
            ->with('categorie:id,nom')
            ->select([
                'id',
                'user_id',
                'categorie_id',
                'montant',
                'date',
                'type',
                'origine',
            ])
            ->orderBy('date')
            ->get();

        // 3. Construire les datasets.
        return [
            'anomalies' => $this->buildAnomaliesDataset(
                $transactions
            ),

            'segmentation' => $this->buildSegmentationDataset(
                $users,
                $transactions
            ),

            'forecasting' => $this->buildForecastingDataset(
                $transactions
            ),
        ];
    }

    /**
     * DATASET 1 :
     * Détection des dépenses inhabituelles.
     *
     * Une ligne représente une dépense manuelle.
     */
    private function buildAnomaliesDataset(
        Collection $transactions
    ): array {

        return $transactions
            ->filter(
                fn ($transaction) =>
                    $transaction->type === TypeTransaction::DEPENSE
            )
            ->map(function ($transaction) {

                
            return [
                'transaction_id' => $transaction->id,

                'user_id' => $transaction->user_id,

                'montant' => (float) $transaction->montant,

                'categorie' =>
                    $transaction->categorie?->nom
                    ?? 'Sans catégorie',

                'date' => $transaction->date->format('Y-m-d'),

                'jour' => $transaction->date->day,

                'mois' => $transaction->date->month,
            ];


            })
            ->values()
            ->all();
    }

    /**
     * DATASET 2 :
     * Segmentation des profils financiers.
     *
     * Une ligne représente un utilisateur.
     */
    private function buildSegmentationDataset(
        Collection $users,
        Collection $transactions
    ): array {

        return $users
            ->map(function ($user) use ($transactions) {

                // Transactions de cet utilisateur.
                $userTransactions = $transactions
                    ->where('user_id', $user->id);

                // Séparer revenus et dépenses.
                $revenus = $userTransactions
                    ->where(
                        'type',
                        TypeTransaction::REVENU
                    );

                $depenses = $userTransactions
                    ->where(
                        'type',
                        TypeTransaction::DEPENSE
                    );

                // Totaux financiers.
                $totalRevenus = $revenus->sum(
                    fn ($transaction) =>
                        (float) $transaction->montant
                );

                $totalDepenses = $depenses->sum(
                    fn ($transaction) =>
                        (float) $transaction->montant
                );

                // Dépenses mensuelles moyennes.
                $depensesParMois = $depenses->groupBy(
                    fn ($transaction) =>
                        $transaction->date->format('Y-m')
                );

                $nombreMois = $depensesParMois->count();

                $depensesMoyennes = $nombreMois > 0
                    ? $depensesParMois->avg(
                        fn ($monthTransactions) =>
                            $monthTransactions->sum(
                                fn ($transaction) =>
                                    (float) $transaction->montant
                            )
                    )
                    : 0;

                // Dépense moyenne par transaction.
                $depenseMoyenne = $depenses->isNotEmpty()
                    ? $totalDepenses / $depenses->count()
                    : 0;

                // Taux d'épargne estimé.
                $revenuMensuel = (float) (
                    $user->revenu_mensuel ?? 0
                );

                $tauxEpargne = $revenuMensuel > 0
                    ? (
                        ($revenuMensuel - $depensesMoyennes)
                        / $revenuMensuel
                    ) * 100
                    : 0;

                return [
                    'user_id' => $user->id,

                    'revenu_mensuel' => round(
                        $revenuMensuel,
                        3
                    ),

                    'depenses_moyennes' => round(
                        $depensesMoyennes,
                        3
                    ),

                    'taux_epargne' => round(
                        $tauxEpargne,
                        2
                    ),

                    'nombre_transactions' =>
                        $userTransactions->count(),

                    'depense_moyenne' => round(
                        $depenseMoyenne,
                        3
                    ),
                ];

            })
            ->values()
            ->all();
    }

    /**
     * DATASET 3 :
     * Prévision des dépenses futures.
     *
     * Une ligne représente un mois d'activité.
     */
    private function buildForecastingDataset(
        Collection $transactions
    ): array {

        return $transactions
            ->filter(
                fn ($transaction) =>
                    $transaction->type === TypeTransaction::DEPENSE
            )
            ->groupBy(
                fn ($transaction) =>
                    $transaction->user_id
                    . '_'
                    . $transaction->date->format('Y-m')
            )
            ->map(function ($monthTransactions) {

                $firstTransaction = $monthTransactions->first();

                $totalDepenses = $monthTransactions->sum(
                    fn ($transaction) =>
                        (float) $transaction->montant
                );

                return [
                    'user_id' => $firstTransaction->user_id,

                    'mois' => $firstTransaction->date
                        ->format('Y-m'),

                    'total_depenses' => round(
                        $totalDepenses,
                        3
                    ),

                    'nombre_depenses' =>
                        $monthTransactions->count(),

                    'depense_moyenne' => round(
                        $totalDepenses
                        / $monthTransactions->count(),
                        3
                    ),
                ];

            })
            ->sortBy([
                ['user_id', 'asc'],
                ['mois', 'asc'],
            ])
            ->values()
            ->all();
    }
}
