<?php

// sprint1
use App\Http\Controllers\Admin\CategorieGlobaleController;
// sprint2
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoriePersonnaliseeController;
// sprint3
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
// frontend
use App\Http\Controllers\ObjectifEpargneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
//Gestion user
use App\Http\Controllers\Admin\UserManagementController;
//sprint4
use App\Services\Analytics\AnalyticsDataService;

/* HOME */

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

// =========================================================
// COMPTE SUSPENDU
// =========================================================

Route::view(
    '/compte-suspendu',
    'auth.account-suspended'
)->name('account.suspended');

// =========================================================
// ESPACE UTILISATEUR
// =========================================================

Route::middleware([
    'auth',
    'active',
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

    // Sprint3- Objectifs d'epargne
    Route::resource(
        'objectifs-epargne',
        ObjectifEpargneController::class
    );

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
Route::get('/test-analytics', function (
    AnalyticsDataService $service
) {
    return response()->json(
        $service->getDatasets()
    );
});

// =========================================================
// ESPACE ADMINISTRATEUR
// =========================================================

Route::middleware([
    'auth',
    'active',
    'role:administrateur',
])->group(function () {

    // Dashboard administrateur
    Route::get(
        '/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name(
        'admin.dashboard'
    );

    // =====================================================
    // GESTION DES UTILISATEURS - SPRINT 1
    // =====================================================

    // Afficher la liste des utilisateurs
    Route::get(
        '/admin/users',
        [UserManagementController::class, 'index']
    )->name(
        'admin.users.index'
    );

    // Suspendre un utilisateur
    Route::patch(
        '/admin/users/{user}/suspend',
        [UserManagementController::class, 'suspend']
    )->name(
        'admin.users.suspend'
    );

    // Réactiver un utilisateur
    Route::patch(
        '/admin/users/{user}/activate',
        [UserManagementController::class, 'activate']
    )->name(
        'admin.users.activate'
    );

});


// =========================================================
// CATÉGORIES GLOBALES
// =========================================================

Route::middleware([
    'auth',
    'active',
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

Route::middleware([
    'auth',
    'active',
])->group(function () {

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
