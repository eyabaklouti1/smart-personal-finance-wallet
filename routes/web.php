<?php
//sprint1
use App\Http\Controllers\ProfileController;
//sprint2
use App\Http\Controllers\CategoriePersonnaliseeController;
use App\Http\Controllers\Admin\CategorieGlobaleController;
use App\Http\Controllers\TransactionController;
//frontend
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*  HOME */
//Route::get('/', function () {
//    return view('welcome');
//});

//Route::get('/', function () {
//    return view('home');
//})->name('home');


Route::get('/', [HomeController::class, 'index'])
    ->name('home');


//Espace Utilisateur

Route::middleware([
    'auth',
    'role:utilisateur',
])->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

});

//Catégories personnalisées
Route::middleware([
    'auth',
    'role:utilisateur',
])->group(function () {

    Route::resource(
        'categories-personnalisees',
        CategoriePersonnaliseeController::class
    )->except(['show']);


    Route::post(
    '/categories-personnalisees/quick-store',
    [CategoriePersonnaliseeController::class, 'quickStore']
)->name('categories-personnalisees.quick-store');

});



//Les transactions
Route::middleware([
    'auth',
    'role:utilisateur',
])->group(function () {

    Route::resource(
        'transactions',
        TransactionController::class
    )->except(['show']); //tu peux aussi supprimer complètement :public function show(...)

});

// Espace Administrateur
Route::middleware([
    'auth',
    'role:administrateur',
])->group(function () {

    Route::get(
        '/admin/dashboard',
        [AdminDashboardController::class, 'index']
    )->name('admin.dashboard');;

});

//Catégories globales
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
        )->except(['show']);

    });

//Profil commun Utilisateur / Administrateur

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


