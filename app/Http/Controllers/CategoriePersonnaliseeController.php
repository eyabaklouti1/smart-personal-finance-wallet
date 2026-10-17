<?php

namespace App\Http\Controllers;

use App\Enums\TypeCategorie;
use App\Http\Requests\StoreCategoriePersonnaliseeRequest;
use App\Http\Requests\UpdateCategoriePersonnaliseeRequest;
use Illuminate\Http\JsonResponse;
// Quik Add
use Illuminate\Http\Request;

class CategoriePersonnaliseeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = $request->user()
            ->categories()
            ->where(
                'type',
                TypeCategorie::PERSONNALISEE->value
            )
            ->orderBy('nom')
            ->get();

        return view(
            'categories.personnalisees.index',
            compact('categories')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view(
            'categories.personnalisees.create'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreCategoriePersonnaliseeRequest $request
    ) {
        $request->user()
            ->categories()
            ->create([
                'nom' => $request->nom,

                'type' => TypeCategorie::PERSONNALISEE,
            ]);

        return redirect()
            ->route('categories-personnalisees.index')
            ->with(
                'success',
                'Catégorie ajoutée avec succès.'
            );
    }

    /**
     * Display the specified resource.
     */
    /*public function show(string $id)
    {
        abort(404);
    }*/

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        // Le point important est de vérifier que la catégorie appartient au User connecté.
        $categorie = $request->user()
            ->categories()
            ->where(
                'type',
                TypeCategorie::PERSONNALISEE->value
            )
            ->findOrFail($id);

        return view(
            'categories.personnalisees.edit',
            compact('categorie')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoriePersonnaliseeRequest $request, string $id)
    {
        $categorie = $request->user()
            ->categories()
            ->where(
                'type',
                TypeCategorie::PERSONNALISEE->value
            )
            ->findOrFail($id);

        $categorie->update([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route(
                'categories-personnalisees.index'
            )
            ->with(
                'success',
                'Catégorie modifiée avec succès.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id
    ) {
        $categorie = $request->user()
            ->categories()
            ->where(
                'type',
                TypeCategorie::PERSONNALISEE->value
            )
            ->findOrFail($id);

        /**
         * On interdit la suppression si la catégorie
         * est déjà utilisée par une transaction.
         */
        if (
            $categorie
                ->transactions()
                ->withTrashed()
                ->exists()
            ||
            $categorie
                ->budgets()
                ->withTrashed()
                ->exists()
        ) {

            return redirect()
                ->route(
                    'categories-personnalisees.index'
                )
                ->withErrors([
                    'categorie' => 'Impossible de supprimer cette catégorie car elle est utilisée par une transaction ou un budget.',
                ]);
        }

        $categorie->delete();

        return redirect()
            ->route(
                'categories-personnalisees.index'
            )
            ->with(
                'success',
                'Catégorie supprimée avec succès.'
            );
    }

    // Quik Add
    /**
     * Créer rapidement une catégorie personnalisée
     * depuis le formulaire d'une transaction.
     */
    public function quickStore(
        StoreCategoriePersonnaliseeRequest $request
    ): JsonResponse {

        $categorie = $request
            ->user()
            ->categories()
            ->create([
                'nom' => $request->validated('nom'),

                'type' => TypeCategorie::PERSONNALISEE->value,
            ]);

        return response()->json([
            'message' => 'Catégorie créée avec succès.',

            'categorie' => [
                'id' => $categorie->id,
                'nom' => $categorie->nom,
            ],
        ], 201);
    }
}
