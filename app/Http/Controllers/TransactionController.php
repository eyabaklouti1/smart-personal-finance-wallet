<?php

namespace App\Http\Controllers;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use Brick\Math\BigDecimal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        private readonly FinancialOverviewService $financialOverviewService
    ) {
    }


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
        | On part toujours des transactions
        | appartenant à l'utilisateur connecté.
        |
        */

        $query = $user
            ->transactions()
            ->with('categorie');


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
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'montant',
                        'like',
                        '%' . $search . '%'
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
                $request->integer(
                    'categorie_id'
                )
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
        | Catégories disponibles
        |--------------------------------------------------------------------------
        */

        [
            $globalCategories,
            $personalCategories,
        ] = $this->categoriesFor($user);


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
        ] = $this->categoriesFor(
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
     * Ajouter une transaction.
     */
    public function store(
        StoreTransactionRequest $request
    ): RedirectResponse {

        $validated =
            $request->validated();


        DB::transaction(
            function () use (
                $request,
                $validated
            ) {

                /*
                 * On verrouille l'utilisateur
                 * pendant l'opération financière.
                 */
                $user =
                    User::query()
                        ->whereKey(
                            $request->user()->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                /*
                 * Vérification catégorie.
                 */
                $this->ensureCategoryAccessible(
                    $user,
                    (int) $validated[
                        'categorie_id'
                    ]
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
                 * Création de la transaction.
                 */
                $user
                    ->transactions()
                    ->create(
                        $validated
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

        $transaction =
            $request
                ->user()
                ->transactions()
                ->findOrFail($id);


        [
            $globalCategories,
            $personalCategories,
        ] = $this->categoriesFor(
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

        $validated =
            $request->validated();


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
                 * La transaction doit appartenir
                 * à l'utilisateur connecté.
                 */
                $transaction =
                    $user
                        ->transactions()
                        ->findOrFail($id);


                /*
                 * Vérification catégorie.
                 */
                $this->ensureCategoryAccessible(
                    $user,
                    (int) $validated[
                        'categorie_id'
                    ]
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
                 * Modification.
                 */
                $transaction->update(
                    $validated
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
     * Supprimer une transaction.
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
                 * La transaction doit appartenir
                 * à l'utilisateur connecté.
                 */
                $transaction =
                    $user
                        ->transactions()
                        ->findOrFail($id);


                /*
                 * Vérification financière
                 * avant suppression.
                 */
                $this
                    ->financialOverviewService
                    ->ensureCanDelete(
                        $user,
                        $transaction
                    );


                /*
                 * Suppression.
                 *
                 * Pour le moment il s'agit encore
                 * d'une suppression normale.
                 * SoftDeletes sera traité séparément.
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


    /**
     * Retourne les catégories accessibles
     * à l'utilisateur.
     */
    private function categoriesFor(
        User $user
    ): array {

        /*
        |--------------------------------------------------------------------------
        | Catégories globales
        |--------------------------------------------------------------------------
        |
        | Une catégorie globale valide :
        |
        | type = GLOBALE
        | user_id = NULL
        |
        */

        $globalCategories =
            Categorie::query()
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->whereNull('user_id')
                ->orderBy('nom')
                ->get();


        /*
        |--------------------------------------------------------------------------
        | Catégories personnelles
        |--------------------------------------------------------------------------
        |
        | Une catégorie personnelle :
        |
        | type = PERSONNALISEE
        | user_id = utilisateur connecté
        |
        */

        $personalCategories =
            Categorie::query()
                ->where(
                    'type',
                    TypeCategorie::PERSONNALISEE->value
                )
                ->where(
                    'user_id',
                    $user->id
                )
                ->orderBy('nom')
                ->get();


        /*
         * IMPORTANT :
         *
         * Tableau numérique.
         *
         * Tous les appels doivent donc utiliser :
         *
         * [
         *     $globalCategories,
         *     $personalCategories,
         * ] = $this->categoriesFor(...);
         */

        return [
            $globalCategories,
            $personalCategories,
        ];
    }


    /**
     * Vérifie qu'une catégorie est
     * accessible à l'utilisateur.
     */
    private function ensureCategoryAccessible(
        User $user,
        int $categorieId
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Catégorie globale valide
        |--------------------------------------------------------------------------
        */

        $globalExists =
            Categorie::query()
                ->whereKey(
                    $categorieId
                )
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->whereNull('user_id')
                ->exists();


        /*
        |--------------------------------------------------------------------------
        | Catégorie personnelle du user
        |--------------------------------------------------------------------------
        */

        $personalExists =
            $user
                ->categories()
                ->whereKey(
                    $categorieId
                )
                ->where(
                    'type',
                    TypeCategorie::PERSONNALISEE->value
                )
                ->exists();


        /*
        |--------------------------------------------------------------------------
        | Refus
        |--------------------------------------------------------------------------
        */

        if (
            !$globalExists
            && !$personalExists
        ) {

            throw ValidationException::withMessages([
                'categorie_id' =>
                    'La catégorie sélectionnée n’est pas disponible.',
            ]);
        }
    }
}