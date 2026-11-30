
<?php

// Sprint 1
use App\Http\Controllers\Admin\CategorieGlobaleController;

// Sprint 2
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoriePersonnaliseeController;

// Sprint 3
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ObjectifEpargneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;

// Gestion des utilisateurs
use App\Http\Controllers\Admin\UserManagementController;

// Sprint 4
use App\Http\Controllers\NotificationController;

use Illuminate\Support\Facades\Route;


// =========================================================
// HOME
// =========================================================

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

    // Dashboard utilisateur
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


    // =====================================================
    // SPRINT 3 - OBJECTIFS D'ÉPARGNE
    // =====================================================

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

    // Liste des utilisateurs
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
// CATÉGORIES GLOBALES - ADMINISTRATEUR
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


// =========================================================
// SPRINT 4 - GESTION DES NOTIFICATIONS
// COMMUN UTILISATEUR / ADMINISTRATEUR
// =========================================================

Route::middleware([
    'auth',
    'active',
])->group(function () {

    // Afficher les notifications
    Route::get(
        '/notifications',
        [
            NotificationController::class,
            'index',
        ]
    )->name(
        'notifications.index'
    );

    // Marquer toutes les notifications comme lues
    Route::patch(
        '/notifications/read-all',
        [
            NotificationController::class,
            'markAllAsRead',
        ]
    )->name(
        'notifications.readAll'
    );

    // Marquer une notification comme lue
    Route::patch(
        '/notifications/{id}/read',
        [
            NotificationController::class,
            'markAsRead',
        ]
    )->name(
        'notifications.read'
    );

    // Supprimer une notification
    Route::delete(
        '/notifications/{id}',
        [
            NotificationController::class,
            'destroy',
        ]
    )->name(
        'notifications.destroy'
    );

});


// =========================================================
// AUTHENTIFICATION
// =========================================================

require __DIR__.'/auth.php';
