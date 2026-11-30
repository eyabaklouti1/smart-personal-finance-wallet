<?php

namespace App\Http\Controllers;

use App\Enums\OrigineTransaction;
use App\Enums\TypeTransaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\User;
use App\Services\CategorieAccessService;
use App\Services\FinancialOverviewService;
use App\Services\Notifications\BudgetNotificationService;
use Brick\Math\BigDecimal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        private readonly FinancialOverviewService $financialOverviewService,
        private readonly CategorieAccessService $categorieAccessService,
        private readonly BudgetNotificationService $budgetNotificationService
    ) {}

    /**
     * Historique des transactions.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
         |--------------------------------------------------------------------------
         | Requête de base
         |--------------------------------------------------------------------------
         |
         | On récupère uniquement les transactions
         | appartenant à l'utilisateur connecté.
         |
         | Les transactions manuelles ET les transactions
         | automatiques d'épargne restent visibles
         | dans l'historique.
         |
         */

        $query = $user
            ->transactions()
            ->with([
                'categorie',
                'objectifEpargne',
            ]);

        /*
         |--------------------------------------------------------------------------
         | Recherche
         |--------------------------------------------------------------------------
         */

        if ($request->filled('q')) {
            $search = trim(
                (string) $request->input('q')
            );

            $query->where(
                function ($q) use ($search) {
                    $q->where(
                        'description',
                        'like',
                        '%'.$search.'%'
                    )
                        ->orWhere(
                            'montant',
                            'like',
                            '%'.$search.'%'
                        );
                }
            );
        }

        /*
         |--------------------------------------------------------------------------
         | Filtre période
         |--------------------------------------------------------------------------
         */

        $periode = $request->input(
            'periode',
            'tout'
        );

        if ($periode === 'mois') {
            $query
                ->whereYear(
                    'date',
                    now()->year
                )
                ->whereMonth(
                    'date',
                    now()->month
                );
        }

        if ($periode === '3_mois') {
            $query->whereDate(
                'date',
                '>=',
                now()
                    ->subMonths(2)
                    ->startOfMonth()
            );
        }

        if ($periode === 'annee') {
            $query->whereYear(
                'date',
                now()->year
            );
        }

        /*
         |--------------------------------------------------------------------------
         | Filtre catégorie
         |--------------------------------------------------------------------------
         */

        if ($request->filled('categorie_id')) {
            $query->where(
                'categorie_id',
                $request->integer('categorie_id')
            );
        }

        /*
         |--------------------------------------------------------------------------
         | Filtre type
         |--------------------------------------------------------------------------
         */

        if ($request->filled('type')) {
            $query->where(
                'type',
                $request->input('type')
            );
        }

        /*
         |--------------------------------------------------------------------------
         | Résumé dynamique des résultats filtrés
         |--------------------------------------------------------------------------
         |
         | Ici on conserve toutes les transactions,
         | y compris celles liées à l'épargne.
         |
         | Cela permet au bilan filtré de correspondre
         | exactement aux mouvements affichés.
         |
         */

        $transactionsCount =
            (clone $query)->count();

        $totalRevenus =
            (clone $query)
                ->where(
                    'type',
                    TypeTransaction::REVENU->value
                )
                ->sum('montant');

        $totalDepenses =
            (clone $query)
                ->where(
                    'type',
                    TypeTransaction::DEPENSE->value
                )
                ->sum('montant');

        $balanceDecimal =
            BigDecimal::of(
                (string) ($totalRevenus ?? '0')
            )
                ->minus(
                    BigDecimal::of(
                        (string) ($totalDepenses ?? '0')
                    )
                )
                ->toScale(3);

        $balance =
            (string) $balanceDecimal;

        $balanceIsPositive =
            $balanceDecimal
                ->isGreaterThanOrEqualTo(
                    BigDecimal::zero()
                );

        /*
         |--------------------------------------------------------------------------
         | Pagination
         |--------------------------------------------------------------------------
         */

        $transactions =
            $query
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();

        /*
         |--------------------------------------------------------------------------
         | Catégories accessibles
         |--------------------------------------------------------------------------
         |
         | Le service exclut automatiquement :
         |
         | - les catégories appartenant à un autre user
         | - les catégories système
         |
         */

        [
            $globalCategories,
            $personalCategories,
        ] = $this
            ->categorieAccessService
            ->categoriesForUser($user);

        return view(
            'transactions.index',
            compact(
                'transactions',
                'transactionsCount',
                'balance',
                'balanceIsPositive',
                'globalCategories',
                'personalCategories'
            )
        );
    }

    /**
     * Formulaire d'ajout.
     */
    public function create(Request $request): View
    {
        [
            $globalCategories,
            $personalCategories,
        ] = $this
            ->categorieAccessService
            ->categoriesForUser(
                $request->user()
            );

        return view(
            'transactions.create',
            compact(
                'globalCategories',
                'personalCategories'
            )
        );
    }

    /**
     * Ajouter une transaction manuelle.
     */
    public function store(
        StoreTransactionRequest $request
    ): RedirectResponse {

        $validated = $request->validated();

        DB::transaction(
            function () use (
                $request,
                $validated
            ) {

                /*
                 * Verrouillage utilisateur.
                 */
                $user =
                    User::query()
                        ->whereKey(
                            $request->user()->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * Sprint 4 - Notifications
                 *
                 * Mémoriser les budgets déjà
                 * dépassés AVANT la création.
                 *
                 * Cette vérification se fait
                 * sous le verrou utilisateur.
                 */
                $beforeIds =
                    $this->budgetNotificationService
                        ->exceededBudgetIds($user);

                /*
                 * Vérifier que la catégorie
                 * appartient bien aux catégories
                 * utilisables par cet utilisateur.
                 *
                 * La catégorie système
                 * "Objectif d'épargne"
                 * est automatiquement refusée.
                 */
                $this
                    ->categorieAccessService
                    ->findAccessibleForUser(
                        $user,
                        (int) $validated['categorie_id']
                    );

                /*
                 * Vérification financière.
                 */
                $this
                    ->financialOverviewService
                    ->ensureCanCreate(
                        $user,
                        $validated['type'],
                        (string) $validated['montant']
                    );

                /*
                 * Une transaction créée depuis
                 * ce CRUD est TOUJOURS manuelle.
                 *
                 * Le frontend ne décide jamais
                 * de l'origine.
                 */
                $user
                    ->transactions()
                    ->create(
                        array_merge(
                            $validated,
                            [
                                'origine' =>
                                    OrigineTransaction::MANUELLE->value,

                                'objectif_epargne_id' => null,
                            ]
                        )
                    );

                /*
                 * Sprint 4 - Notifications
                 *
                 * Après la création, vérifier
                 * si un budget vient d'être
                 * dépassé.
                 *
                 * L'enregistrement de la
                 * notification fait partie
                 * de la transaction SQL.
                 */
                $this
                    ->budgetNotificationService
                    ->notifyNewExceedances(
                        $user,
                        $beforeIds
                    );
            }
        );

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction ajoutée avec succès.'
            );
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        string $id
    ): View {

        /*
         * IMPORTANT Sprint 3 :
         *
         * seules les transactions MANUELLES
         * peuvent être modifiées.
         *
         * Une transaction générée automatiquement
         * par un objectif d'épargne donne 404.
         */
        $transaction =
            $request
                ->user()
                ->transactions()
                ->manuelles()
                ->findOrFail($id);

        [
            $globalCategories,
            $personalCategories,
        ] = $this
            ->categorieAccessService
            ->categoriesForUser(
                $request->user()
            );

        return view(
            'transactions.edit',
            compact(
                'transaction',
                'globalCategories',
                'personalCategories'
            )
        );
    }

    /**
     * Enregistrer la modification.
     */
    public function update(
        UpdateTransactionRequest $request,
        string $id
    ): RedirectResponse {

        $validated = $request->validated();

        DB::transaction(
            function () use (
                $request,
                $validated,
                $id
            ) {

                /*
                 * Verrouillage utilisateur.
                 */
                $user =
                    User::query()
                        ->whereKey(
                            $request->user()->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * IMPORTANT Sprint 3 :
                 *
                 * seules les transactions
                 * manuelles sont modifiables.
                 */
                $transaction =
                    $user
                        ->transactions()
                        ->manuelles()
                        ->whereKey($id)
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * Sprint 4 - Notifications
                 *
                 * Mémoriser les budgets déjà
                 * dépassés AVANT la modification.
                 */
                $beforeIds =
                    $this->budgetNotificationService
                        ->exceededBudgetIds($user);

                /*
                 * Vérification catégorie.
                 */
                $this
                    ->categorieAccessService
                    ->findAccessibleForUser(
                        $user,
                        (int) $validated['categorie_id']
                    );

                /*
                 * Vérification du futur solde.
                 */
                $this
                    ->financialOverviewService
                    ->ensureCanUpdate(
                        $user,
                        $transaction,
                        $validated['type'],
                        (string) $validated['montant']
                    );

                /*
                 * Modification uniquement
                 * des données validées.
                 *
                 * origine et objectif_epargne_id
                 * restent donc intacts.
                 */
                $transaction->update(
                    $validated
                );

                /*
                 * Sprint 4 - Notifications
                 *
                 * Vérifier les nouveaux
                 * dépassements APRÈS
                 * la modification.
                 */
                $this
                    ->budgetNotificationService
                    ->notifyNewExceedances(
                        $user,
                        $beforeIds
                    );
            }
        );

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction modifiée avec succès.'
            );
    }

    /**
     * Supprimer une transaction manuelle.
     */
    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {

        DB::transaction(
            function () use (
                $request,
                $id
            ) {

                /*
                 * Verrouillage utilisateur.
                 */
                $user =
                    User::query()
                        ->whereKey(
                            $request->user()->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * IMPORTANT Sprint 3 :
                 *
                 * une transaction automatique liée
                 * à un objectif d'épargne ne peut
                 * jamais être supprimée directement.
                 */
                $transaction =
                    $user
                        ->transactions()
                        ->manuelles()
                        ->whereKey($id)
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * Vérification financière.
                 */
                $this
                    ->financialOverviewService
                    ->ensureCanDelete(
                        $user,
                        $transaction
                    );

                /*
                 * Transaction utilise SoftDeletes.
                 *
                 * L'historique reste donc
                 * conservé en base.
                 */
                $transaction->delete();
            }
        );

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction supprimée avec succès.'
            );
    }
}
