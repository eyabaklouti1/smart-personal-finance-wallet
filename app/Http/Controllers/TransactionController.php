<?php

namespace App\Http\Controllers;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Brick\Math\BigDecimal;
//sprint2 correction n4
use App\Services\FinancialOverviewService;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{


    public function __construct(
        private readonly FinancialOverviewService
            $financialOverviewService
    ) {

    }
    /**
     * Historique des transactions.
     */
    public function index(
        Request $request
    ): View {

        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | Requête de base
        |--------------------------------------------------------------------------
        |
        | Important :
        | on part TOUJOURS des transactions de l'utilisateur.
        | Un utilisateur ne peut donc jamais voir celles d'un autre compte.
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
        | Catégorie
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
        | Type transaction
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
            'globalCategories' =>
                $globalCategories,

            'personalCategories' =>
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
    public function create(
        Request $request
    ): View {

        [
            'globalCategories' =>
                $globalCategories,

            'personalCategories' =>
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
 * Ajouter transaction.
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
             * pendant l'opération.
             *
             * Cela évite deux dépenses
             * simultanées basées sur
             * le même ancien solde.
             */
            $user = User::query()
                ->whereKey(
                    $request->user()->id
                )
                ->lockForUpdate()
                ->firstOrFail();


            /*
             * Vérification de sécurité
             * de la catégorie.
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
             * Création seulement si
             * toutes les validations passent.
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
     * Modifier transaction.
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
            'globalCategories' =>
                $globalCategories,

            'personalCategories' =>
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
 * Enregistrer modification.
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
             * Verrouillage de l'utilisateur.
             */
            $user = User::query()
                ->whereKey(
                    $request->user()->id
                )
                ->lockForUpdate()
                ->firstOrFail();


            /*
             * Important :
             * on cherche toujours la transaction
             * depuis les transactions du user.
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
             * Vérification financière
             * AVANT modification.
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
             * Modification seulement si
             * le futur solde reste valide.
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
 * Supprimer transaction.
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
            $user = User::query()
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
             * Vérification financière AVANT
             * suppression.
             */
            $this
                ->financialOverviewService
                ->ensureCanDelete(
                    $user,
                    $transaction
                );


            /*
             * Suppression seulement si
             * le solde reste cohérent.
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
     * Catégories accessibles à l'utilisateur.
     */
    private function categoriesFor(
        User $user
    ): array {

        $globalCategories =
            Categorie::query()
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->orderBy('nom')
                ->get();


        $personalCategories =
            $user
                ->categories()
                ->where(
                    'type',
                    TypeCategorie::PERSONNALISEE->value
                )
                ->orderBy('nom')
                ->get();


        return compact(
            'globalCategories',
            'personalCategories'
        );
    }


    /**
     * Sécurité catégorie.
     */
    private function ensureCategoryAccessible(
        User $user,
        int $categorieId
    ): void {

        $globalExists =
            Categorie::query()
                ->whereKey($categorieId)
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->exists();


        $personalExists =
            $user
                ->categories()
                ->whereKey($categorieId)
                ->where(
                    'type',
                    TypeCategorie::PERSONNALISEE->value
                )
                ->exists();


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