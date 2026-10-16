<?php

// sprint1
use App\Http\Controllers\ProfileController;

// sprint2
use App\Http\Controllers\CategoriePersonnaliseeController;
use App\Http\Controllers\Admin\CategorieGlobaleController;
use App\Http\Controllers\TransactionController;

// sprint3
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ObjectifEpargneController;

// frontend
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;


/* HOME */

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');


// =========================================================
// ESPACE UTILISATEUR
// =========================================================

Route::middleware([
    'auth',
    'role:utilisateur',
])->group(function () {

    // Dashboard
    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');


    // =====================================================
    // SPRINT 2 - CATÉGORIES PERSONNALISÉES
    // =====================================================

    Route::resource(
        'categories-personnalisees',
        CategoriePersonnaliseeController::class
    )->except([
        'show',
    ]);


    Route::post(
        '/categories-personnalisees/quick-store',
        [
            CategoriePersonnaliseeController::class,
            'quickStore',
        ]
    )->name(
        'categories-personnalisees.quick-store'
    );


    // =====================================================
    // SPRINT 2 - TRANSACTIONS
    // =====================================================

    Route::resource(
        'transactions',
        TransactionController::class
    )->except([
        'show',
    ]);


    // =====================================================
    // SPRINT 3 - BUDGETS
    // =====================================================

    Route::resource(
        'budgets',
        BudgetController::class
    )->except([
        'show',
    ]);

    //Sprint3- Objectifs d'epargne
    Route::resource(
        'objectifs-epargne',
        ObjectifEpargneController::class
    )->except([
        'show',
    ]);


    Route::post(
        '/objectifs-epargne/{id}/epargner',
        [
            ObjectifEpargneController::class,
            'epargner',
        ]
    )->name(
        'objectifs-epargne.epargner'
    );


    Route::post(
        '/objectifs-epargne/{id}/retirer',
        [
            ObjectifEpargneController::class,
            'retirer',
        ]
    )->name(
        'objectifs-epargne.retirer'
    );

});


// =========================================================
// ESPACE ADMINISTRATEUR
// =========================================================

Route::middleware([
    'auth',
    'role:administrateur',
])->group(function () {

    Route::get(
        '/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name(
        'admin.dashboard'
    );

});


// =========================================================
// CATÉGORIES GLOBALES
// =========================================================

Route::middleware([
    'auth',
    'role:administrateur',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'categories-globales',
            CategorieGlobaleController::class
        )->except([
            'show',
        ]);

    });


// =========================================================
// PROFIL COMMUN UTILISATEUR / ADMINISTRATEUR
// =========================================================

Route::middleware(
    'auth'
)->group(function () {

    Route::get(
        '/profile',
        [
            ProfileController::class,
            'edit',
        ]
    )->name(
        'profile.edit'
    );


    Route::patch(
        '/profile',
        [
            ProfileController::class,
            'update',
        ]
    )->name(
        'profile.update'
    );


    Route::delete(
        '/profile',
        [
            ProfileController::class,
            'destroy',
        ]
    )->name(
        'profile.destroy'
    );

});


require __DIR__.'/auth.php';