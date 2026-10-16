<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use App\Services\BudgetService;
use App\Services\CategorieAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function __construct(
        private readonly BudgetService $budgetService,
        private readonly CategorieAccessService $categorieAccessService
    ) {
    }


    public function index(
        Request $request
    ): View {

        $budgets =
            $request
                ->user()
                ->budgets()
                ->with('categorie')
                ->orderByDesc('mois')
                ->orderByDesc('id')
                ->paginate(10);


        /*
         * On prépare les calculs backend.
         *
         * Le frontend sera fait plus tard.
         */
        $budgets->through(
            function (Budget $budget) {

                return [
                    'budget' =>
                        $budget,

                    'indicateurs' =>
                        $this
                            ->budgetService
                            ->indicators(
                                $budget
                            ),
                ];
            }
        );


        return view(
            'budgets.index',
            compact('budgets')
        );
    }


    public function create(
        Request $request
    ): View {

        [
            $globalCategories,
            $personalCategories,
        ] = $this
            ->categorieAccessService
            ->categoriesForUser(
                $request->user()
            );


        return view(
            'budgets.create',
            compact(
                'globalCategories',
                'personalCategories'
            )
        );
    }


    public function store(
        StoreBudgetRequest $request
    ): RedirectResponse {

        $this
            ->budgetService
            ->create(
                $request->user(),
                $request->validated()
            );


        return redirect()
            ->route(
                'budgets.index'
            )
            ->with(
                'success',
                'Budget ajouté avec succès.'
            );
    }


    public function edit(
        Request $request,
        string $id
    ): View {

        $budget =
            $request
                ->user()
                ->budgets()
                ->with('categorie')
                ->findOrFail(
                    $id
                );


        [
            $globalCategories,
            $personalCategories,
        ] = $this
            ->categorieAccessService
            ->categoriesForUser(
                $request->user()
            );


        return view(
            'budgets.edit',
            compact(
                'budget',
                'globalCategories',
                'personalCategories'
            )
        );
    }


    public function update(
        UpdateBudgetRequest $request,
        string $id
    ): RedirectResponse {

        $budget =
            $request
                ->user()
                ->budgets()
                ->findOrFail(
                    $id
                );


        $this
            ->budgetService
            ->update(
                $request->user(),
                $budget,
                $request->validated()
            );


        return redirect()
            ->route(
                'budgets.index'
            )
            ->with(
                'success',
                'Budget modifié avec succès.'
            );
    }


    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {

        $budget =
            $request
                ->user()
                ->budgets()
                ->findOrFail(
                    $id
                );


        $this
            ->budgetService
            ->delete(
                $request->user(),
                $budget
            );


        return redirect()
            ->route(
                'budgets.index'
            )
            ->with(
                'success',
                'Budget supprimé avec succès.'
            );
    }
}