<?php

namespace App\Http\Controllers;

use App\Http\Requests\EpargnerObjectifRequest;
use App\Http\Requests\RetirerObjectifRequest;
use App\Http\Requests\StoreObjectifEpargneRequest;
use App\Http\Requests\UpdateObjectifEpargneRequest;
use App\Models\ObjectifEpargne;
use App\Services\ObjectifEpargneService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObjectifEpargneController extends Controller
{
    public function __construct(
        private readonly ObjectifEpargneService $objectifEpargneService
    ) {
    }


    /*
    |--------------------------------------------------------------------------
    | Liste des objectifs
    |--------------------------------------------------------------------------
    */
    public function index(
        Request $request
    ): View {
        $objectifs = $request
            ->user()
            ->objectifsEpargne()
            ->orderBy('date_limite')
            ->paginate(10);

        $objectifs->through(
            function (ObjectifEpargne $objectif) {
                return [
                    'objectif' => $objectif,

                    'progression' => $this
                        ->objectifEpargneService
                        ->progression($objectif),

                    'est_atteint' => $this
                        ->objectifEpargneService
                        ->estAtteint($objectif),
                ];
            }
        );

        return view(
            'objectifs-epargne.index',
            compact('objectifs')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Détail d'un objectif
    |--------------------------------------------------------------------------
    */
    public function show(
        Request $request,
        string $id
    ): View {
        /*
         * Recherche à travers l'utilisateur connecté.
         *
         * Ainsi un utilisateur ne peut pas consulter
         * l'objectif d'un autre utilisateur en modifiant l'URL.
         */
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->with([
                'transactions' => function ($query) {
                    $query
                        ->orderByDesc('date')
                        ->orderByDesc('id');
                },
            ])
            ->findOrFail($id);


        $progression = $this
            ->objectifEpargneService
            ->progression($objectif);


        $estAtteint = $this
            ->objectifEpargneService
            ->estAtteint($objectif);


        $montantRestant = $this
            ->objectifEpargneService
            ->montantRestant($objectif);


        return view(
            'objectifs-epargne.show',
            compact(
                'objectif',
                'progression',
                'estAtteint',
                'montantRestant'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Formulaire création
    |--------------------------------------------------------------------------
    */
    public function create(): View
    {
        return view(
            'objectifs-epargne.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Création
    |--------------------------------------------------------------------------
    */
    public function store(
        StoreObjectifEpargneRequest $request
    ): RedirectResponse {
        $this
            ->objectifEpargneService
            ->create(
                $request->user(),
                $request->validated()
            );

        return redirect()
            ->route(
                'objectifs-epargne.index'
            )
            ->with(
                'success',
                'Objectif d’épargne ajouté avec succès.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Formulaire modification
    |--------------------------------------------------------------------------
    */
    public function edit(
        Request $request,
        string $id
    ): View {
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->findOrFail($id);

        return view(
            'objectifs-epargne.edit',
            compact('objectif')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Modification
    |--------------------------------------------------------------------------
    */
    public function update(
        UpdateObjectifEpargneRequest $request,
        string $id
    ): RedirectResponse {
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->findOrFail($id);


        $this
            ->objectifEpargneService
            ->update(
                $request->user(),
                $objectif,
                $request->validated()
            );


        /*
         * Après modification,
         * retour sur la page détail.
         */
        return redirect()
            ->route(
                'objectifs-epargne.show',
                $objectif->id
            )
            ->with(
                'success',
                'Objectif d’épargne modifié avec succès.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Épargner
    |--------------------------------------------------------------------------
    */
    public function epargner(
        EpargnerObjectifRequest $request,
        string $id
    ): RedirectResponse {
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->findOrFail($id);


        $this
            ->objectifEpargneService
            ->epargner(
                $request->user(),
                $objectif,
                (string) $request->validated(
                    'montant'
                )
            );


        /*
         * L'action est effectuée depuis la page détail.
         *
         * On reste donc sur cette page afin de voir
         * immédiatement :
         *
         * - le nouveau montant actuel ;
         * - la nouvelle progression ;
         * - le nouveau montant restant ;
         * - la nouvelle transaction dans l'historique.
         */
        return redirect()
            ->route(
                'objectifs-epargne.show',
                $objectif->id
            )
            ->with(
                'success',
                'Montant épargné avec succès.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Retirer de l'épargne
    |--------------------------------------------------------------------------
    */
    public function retirer(
        RetirerObjectifRequest $request,
        string $id
    ): RedirectResponse {
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->findOrFail($id);


        $this
            ->objectifEpargneService
            ->retirer(
                $request->user(),
                $objectif,
                (string) $request->validated(
                    'montant'
                )
            );


        /*
         * Même principe que pour Épargner :
         * retour sur le détail de l'objectif.
         */
        return redirect()
            ->route(
                'objectifs-epargne.show',
                $objectif->id
            )
            ->with(
                'success',
                'Montant retiré de l’épargne avec succès.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Suppression
    |--------------------------------------------------------------------------
    */
    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {
        $objectif = $request
            ->user()
            ->objectifsEpargne()
            ->findOrFail($id);


        $this
            ->objectifEpargneService
            ->delete(
                $request->user(),
                $objectif
            );


        /*
         * L'objectif a été supprimé.
         *
         * Impossible de retourner sur sa page show :
         * retour logique vers la liste.
         */
        return redirect()
            ->route(
                'objectifs-epargne.index'
            )
            ->with(
                'success',
                'Objectif supprimé avec succès.'
            );
    }
}