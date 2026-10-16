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


    public function index(
        Request $request
    ): View {

        $objectifs =
            $request
                ->user()
                ->objectifsEpargne()
                ->orderBy('date_limite')
                ->paginate(10);


        $objectifs->through(
            function (ObjectifEpargne $objectif) {

                return [
                    'objectif' =>
                        $objectif,

                    'progression' =>
                        $this
                            ->objectifEpargneService
                            ->progression(
                                $objectif
                            ),

                    'est_atteint' =>
                        $this
                            ->objectifEpargneService
                            ->estAtteint(
                                $objectif
                            ),
                ];
            }
        );


        return view(
            'objectifs-epargne.index',
            compact('objectifs')
        );
    }


    public function create(): View
    {
        return view(
            'objectifs-epargne.create'
        );
    }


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


    public function edit(
        Request $request,
        string $id
    ): View {

        $objectif =
            $request
                ->user()
                ->objectifsEpargne()
                ->findOrFail(
                    $id
                );


        return view(
            'objectifs-epargne.edit',
            compact('objectif')
        );
    }


    public function update(
        UpdateObjectifEpargneRequest $request,
        string $id
    ): RedirectResponse {

        $objectif =
            $request
                ->user()
                ->objectifsEpargne()
                ->findOrFail(
                    $id
                );


        $this
            ->objectifEpargneService
            ->update(
                $request->user(),
                $objectif,
                $request->validated()
            );


        return redirect()
            ->route(
                'objectifs-epargne.index'
            )
            ->with(
                'success',
                'Objectif d’épargne modifié avec succès.'
            );
    }


    public function epargner(
        EpargnerObjectifRequest $request,
        string $id
    ): RedirectResponse {

        $objectif =
            $request
                ->user()
                ->objectifsEpargne()
                ->findOrFail(
                    $id
                );


        $this
            ->objectifEpargneService
            ->epargner(
                $request->user(),
                $objectif,
                (string) $request->validated(
                    'montant'
                )
            );


        return redirect()
            ->route(
                'objectifs-epargne.index'
            )
            ->with(
                'success',
                'Montant épargné avec succès.'
            );
    }


    public function retirer(
        RetirerObjectifRequest $request,
        string $id
    ): RedirectResponse {

        $objectif =
            $request
                ->user()
                ->objectifsEpargne()
                ->findOrFail(
                    $id
                );


        $this
            ->objectifEpargneService
            ->retirer(
                $request->user(),
                $objectif,
                (string) $request->validated(
                    'montant'
                )
            );


        return redirect()
            ->route(
                'objectifs-epargne.index'
            )
            ->with(
                'success',
                'Montant retiré de l’épargne avec succès.'
            );
    }


    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {

        $objectif =
            $request
                ->user()
                ->objectifsEpargne()
                ->findOrFail(
                    $id
                );


        $this
            ->objectifEpargneService
            ->delete(
                $request->user(),
                $objectif
            );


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