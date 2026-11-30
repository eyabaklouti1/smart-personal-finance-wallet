
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Commandes Artisan
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Actualisation automatique des analyses financières
|--------------------------------------------------------------------------
|
| Tous les jours à 02h00 :
| - Exportation des données MySQL
| - Prétraitement des datasets
| - Détection des anomalies (Isolation Forest)
| - Segmentation des utilisateurs (K-Means)
| - Prévisions financières (Linear Regression)
| - Validation des cinq fichiers JSON
| - Publication dans le slot inactif
|
*/

Schedule::command('analytics:refresh')
    ->dailyAt('02:00')
    ->withoutOverlapping(120);
