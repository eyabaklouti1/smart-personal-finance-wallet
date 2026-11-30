<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Enums\OrigineTransaction;
use App\Enums\TypeTransaction;
use App\Models\Budget;
use App\Models\ObjectifEpargne;
use App\Services\FinancialOverviewService;
use App\Services\Analytics\AnalyticsResultService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly FinancialOverviewService $financialOverviewService,
        private readonly AnalyticsResultService $analyticsResultService
    ) {
    }

    /**
     * Dashboard utilisateur.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();

        /*
        |--------------------------------------------------------------------------
        | 1. SITUATION FINANCIÈRE
        |--------------------------------------------------------------------------
        */

        $soldeDisponible = (string)
            $this->financialOverviewService->currentBalance($user);

        $monthlyTransactions = $user->transactions()
            ->manuelles()
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month);

        $revenusMois = (string) (clone $monthlyTransactions)
            ->where('type', TypeTransaction::REVENU->value)
            ->sum('montant');

        $depensesMois = (string) (clone $monthlyTransactions)
            ->where('type', TypeTransaction::DEPENSE->value)
            ->sum('montant');

        

        

        /*
        |--------------------------------------------------------------------------
        | 3. HISTORIQUE DES REVENUS ET DÉPENSES
        |--------------------------------------------------------------------------
        */

        $historiqueTransactions = $user->transactions()
            ->manuelles()
            ->whereBetween('date', [
                $now->copy()->subMonths(5)->startOfMonth(),
                $now->copy()->endOfMonth(),
            ])
            ->get(['type', 'montant', 'date']);

        $chartLabels = [];
        $chartRevenus = [];
        $chartDepenses = [];

        for ($i = 5; $i >= 0; $i--) {

            $mois = $now->copy()->subMonths($i);
            $moisKey = $mois->format('Y-m');

            $transactionsMois = $historiqueTransactions->filter(
                fn ($transaction) =>
                    $transaction->date->format('Y-m') === $moisKey
            );

            $chartLabels[] = $mois->locale('fr')
                ->translatedFormat('M Y');

            $chartRevenus[] = (float) $transactionsMois
                ->where('type', TypeTransaction::REVENU)
                ->sum('montant');

            $chartDepenses[] = (float) $transactionsMois
                ->where('type', TypeTransaction::DEPENSE)
                ->sum('montant');
        }

        /*
        |--------------------------------------------------------------------------
        | 4. RÉPARTITION DES DÉPENSES PAR CATÉGORIE
        |--------------------------------------------------------------------------
        */

        $depensesCategories = $user->transactions()
            ->manuelles()
            ->with('categorie')
            ->where('type', TypeTransaction::DEPENSE->value)
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month)
            ->get()
            ->groupBy(
                fn ($transaction) =>
                    $transaction->categorie?->nom ?? 'Sans catégorie'
            );

        $categorieLabels = [];
        $categorieMontants = [];

        foreach ($depensesCategories as $nom => $transactions) {
            $categorieLabels[] = $nom;
            $categorieMontants[] = (float) $transactions->sum('montant');
        }

        /*
        |--------------------------------------------------------------------------
        | 5. BUDGETS DU MOIS
        |--------------------------------------------------------------------------
        */

        $budgets = $user->budgets()
            ->with('categorie')
            ->where('mois', $now->format('Y-m'))
            ->get()
            ->map(function ($budget) use ($user, $now) {

                $montantUtilise = $user->transactions()
                    ->manuelles()
                    ->where('categorie_id', $budget->categorie_id)
                    ->where('type', TypeTransaction::DEPENSE->value)
                    ->whereYear('date', $now->year)
                    ->whereMonth('date', $now->month)
                    ->sum('montant');

                $limite = (float) $budget->montant_limite;
                $utilise = (float) $montantUtilise;

                $progression = $limite > 0
                    ? ($utilise / $limite) * 100
                    : 0;

                $depasse = $utilise > $limite;

                return [
                    'budget' => $budget,

                    'indicators' => [
                        'montant_utilise' => $utilise,
                        'montant_restant' => max(0, $limite - $utilise),
                        'progression' => $progression,
                        'est_depasse' => $depasse,
                        'depassement' => max(0, $utilise - $limite),

                        'niveau' => $depasse
                            ? 'depasse'
                            : ($progression >= 80 ? 'eleve' : 'normal'),
                    ],
                ];
            });

        $budgetLabels = [];
        $budgetProgressions = [];

        foreach ($budgets as $item) {
            $budgetLabels[] = $item['budget']->categorie?->nom ?? 'Budget';
            $budgetProgressions[] = $item['indicators']['progression'];
        }

        /*
        |--------------------------------------------------------------------------
        | 6. OBJECTIFS D'ÉPARGNE
        |--------------------------------------------------------------------------
        */

        $objectifsEpargne = $user->objectifsEpargne()
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($objectif) {

                $actuel = (float) $objectif->montant_actuel;
                $cible = (float) $objectif->montant_cible;

                $progression = $cible > 0
                    ? ($actuel / $cible) * 100
                    : 0;

                return [
                    'objectif' => $objectif,
                    'progression' => $progression,
                    'montantRestant' => max(0, $cible - $actuel),
                    'estAtteint' => $actuel >= $cible,
                ];
            });

        $objectifLabels = [];
        $objectifProgressions = [];

        foreach ($objectifsEpargne as $item) {
            $objectifLabels[] = $item['objectif']->nom;
            $objectifProgressions[] = $item['progression'];
        }

        /*
        |--------------------------------------------------------------------------
        | 7. RÉSULTATS DATA MINING
        |--------------------------------------------------------------------------
        */

        $results = $this->analyticsResultService
            ->getResultsForUser((int) $user->id);

        // Anomalies détectées
        $anomalies = collect($results['anomalies'] ?? [])
            ->filter(fn ($item) =>
                is_array($item)
                && in_array(
                    $item['is_anomaly'] ?? false,
                    [true, 1],
                    true
                )
            )
            ->values();

        // Prévisions financières
        $forecasting = $results['forecasting'] ?? [];

        $forecast = collect($forecasting)->first();

        $prevision = (float) (
            $forecast['depenses_previsionnelles'] ?? 0
        );

        $moisPrevisionnel = $forecast['mois_previsionnel'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | 8. DONNÉES DES GRAPHIQUES CHART.JS
        |--------------------------------------------------------------------------
        */

        $historiquePrevision = $forecast['depenses_historiques'] ?? [];

        $previsionLabels = [];
        $previsionHistorique = [];

        foreach ($historiquePrevision as $item) {
            $previsionLabels[] = $item['mois'] ?? '';

            $previsionHistorique[] = (float) (
                $item['total_depenses'] ?? 0
            );
        }

        if ($moisPrevisionnel) {
            $previsionLabels[] = $moisPrevisionnel;
            $previsionHistorique[] = null;
        }

        $previsionFuture = array_fill(
            0,
            count($previsionLabels),
            null
        );

        if ($moisPrevisionnel) {
            $previsionFuture[count($previsionFuture) - 1] = $prevision;
        }

        $chartData = [
            'labels' => $chartLabels,
            'revenus' => $chartRevenus,
            'depenses' => $chartDepenses,

            'categories' => [
                'labels' => $categorieLabels,
                'values' => $categorieMontants,
            ],

            'budgets' => [
                'labels' => $budgetLabels,
                'values' => $budgetProgressions,
            ],

            'objectifs' => [
                'labels' => $objectifLabels,
                'values' => $objectifProgressions,
            ],

            'previsions' => [
                'labels' => $previsionLabels,
                'historique' => $previsionHistorique,
                'future' => $previsionFuture,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | 9. AFFICHAGE DU DASHBOARD
        |--------------------------------------------------------------------------
        */

        
    return view('dashboard', compact(
        'user',
        'soldeDisponible',
        'revenusMois',
        'depensesMois',
        'budgets',
        'objectifsEpargne',
        'anomalies',
        'forecast',
        'forecasting',
        'prevision',
        'moisPrevisionnel',
        'chartData'
    ));

    }
}
