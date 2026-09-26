<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TypeCategorie;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategorieGlobaleRequest;
use App\Http\Requests\UpdateCategorieGlobaleRequest;
use App\Models\Categorie;

class CategorieGlobaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::query()
            ->where(
                'type',
                TypeCategorie::GLOBALE->value
            )
            ->whereNull('user_id')
            ->orderBy('nom')
            ->paginate(15);

        return view(
            'admin.categories.index',
            compact('categories')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view(
            'admin.categories.create'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategorieGlobaleRequest $request) 
    {
        Categorie::create([
            'nom' => $request->nom,

            'type' =>
                TypeCategorie::GLOBALE,

            'user_id' => null,
        ]);

        return redirect()
            ->route(
                'admin.categories-globales.index'
            )
            ->with(
                'success',
                'Catégorie globale ajoutée avec succès.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categorie = Categorie::query()
            ->where(
                'type',
                TypeCategorie::GLOBALE->value
            )
            ->whereNull('user_id')
            ->findOrFail($id);

        return view(
            'admin.categories.edit',
            compact('categorie')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateCategorieGlobaleRequest $request,
        string $id
    ) {
        $categorie = Categorie::query()
            ->where(
                'type',
                TypeCategorie::GLOBALE->value
            )
            ->whereNull('user_id')
            ->findOrFail($id);

        $categorie->update([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route(
                'admin.categories-globales.index'
            )
            ->with(
                'success',
                'Catégorie globale modifiée avec succès.'
            );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categorie = Categorie::query()
            ->where(
                'type',
                TypeCategorie::GLOBALE->value
            )
            ->whereNull('user_id')
            ->findOrFail($id);

        /*
         * On interdit la suppression si cette catégorie
         * est déjà utilisée par une transaction.
         */
        if ($categorie->transactions()->withTrashed()->exists()) {
            return redirect()
                ->route(
                    'admin.categories-globales.index'
                )
                ->withErrors([
                    'categorie' =>
                        'Impossible de supprimer cette catégorie car elle est utilisée par une transaction.'
                ]);
        }

        $categorie->delete();

        return redirect()
            ->route(
                'admin.categories-globales.index'
            )
            ->with(
                'success',
                'Catégorie globale supprimée avec succès.'
            );
    }
}
