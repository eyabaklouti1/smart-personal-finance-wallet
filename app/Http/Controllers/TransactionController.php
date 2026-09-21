<?php

namespace App\Http\Controllers;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()
            ->transactions()
            ->with('categorie')
            ->orderByDesc('date')
            ->orderByDesc('id');

        /*
         * Filtre par type :
         * revenu / depense
         */
        if ($request->filled('type')) {
            $query->where(
                'type',
                $request->type
            );
        }

        /*
         * Filtre par catégorie.
         */
        if ($request->filled('categorie_id')) {
            $query->where(
                'categorie_id',
                $request->categorie_id
            );
        }

        /*
         * Filtre par date.
         */
        if ($request->filled('date')) {
            $query->whereDate(
                'date',
                $request->date
            );
        }

        $transactions = $query
            ->paginate(15)
            ->withQueryString();

        $categories = $this
            ->categoriesDisponibles(
                $request->user()
            );

        return view(
            'transactions.index',
            compact(
                'transactions',
                'categories'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $categories = $this
            ->categoriesDisponibles(
                $request->user()
            );

        return view(
            'transactions.create',
            compact('categories')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreTransactionRequest $request
    ) {
        $data = $request->validated();

        $request->user()
            ->transactions()
            ->create($data);

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction ajoutée avec succès.'
            );
    }

    /**
     * Display the specified resource.
    **/
    
    /*public function show(string $id)
    {
        abort(404);
    }*/

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(
        Request $request,
        string $id
    ) {
        /*
         * On récupère uniquement une transaction
         * appartenant à l'utilisateur connecté.
         */
        $transaction = $request->user()
            ->transactions()
            ->findOrFail($id);

        $categories = $this
            ->categoriesDisponibles(
                $request->user()
            );

        return view(
            'transactions.edit',
            compact(
                'transaction',
                'categories'
            )
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateTransactionRequest $request,
        string $id
    ) {
        $transaction = $request->user()
            ->transactions()
            ->findOrFail($id);

        $transaction->update(
            $request->validated()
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
    ) {
        $transaction = $request->user()
            ->transactions()
            ->findOrFail($id);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction supprimée avec succès.'
            );
    }


    /**
     * Retourne :
     *
     * - toutes les catégories globales
     * - les catégories personnalisées
     *   appartenant à l'utilisateur
     */
    private function categoriesDisponibles(
        User $user
    ) {
        return Categorie::query()
            ->where(function ($query) use ($user) {

                /*
                 * Catégories globales.
                 */
                $query->where(function ($query) {
                    $query
                        ->where(
                            'type',
                            TypeCategorie::GLOBALE->value
                        )
                        ->whereNull('user_id');
                })

                /*
                 * OU catégories personnelles
                 * de l'utilisateur.
                 */
                ->orWhere(function ($query) use ($user) {
                    $query
                        ->where(
                            'type',
                            TypeCategorie::PERSONNALISEE->value
                        )
                        ->where(
                            'user_id',
                            $user->id
                        );
                });
            })

            ->orderBy('nom')
            ->get();
    }
}
