<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Utilisateurs
        |--------------------------------------------------------------------------
        */

        Schema::table('users', function (Blueprint $table) {

            $table
                ->decimal(
                    'revenu_mensuel',
                    15,
                    3
                )
                ->nullable()
                ->change();


            $table
                ->decimal(
                    'solde',
                    15,
                    3
                )
                ->nullable()
                ->change();

        });


        /*
        |--------------------------------------------------------------------------
        | Transactions
        |--------------------------------------------------------------------------
        */

        Schema::table('transactions', function (Blueprint $table) {

            $table
                ->decimal(
                    'montant',
                    15,
                    3
                )
                ->change();

        });
    }


    public function down(): void
    {
        /*
         * ATTENTION :
         *
         * Revenir de 3 décimales vers 2 peut
         * supprimer des millimes.
         *
         * Ce rollback ne doit donc pas être utilisé
         * après l'enregistrement de montants
         * comportant réellement 3 décimales.
         */

        Schema::table('users', function (Blueprint $table) {

            $table
                ->decimal(
                    'revenu_mensuel',
                    10,
                    2
                )
                ->nullable()
                ->change();


            $table
                ->decimal(
                    'solde',
                    12,
                    2
                )
                ->nullable()
                ->change();

        });


        Schema::table('transactions', function (Blueprint $table) {

            $table
                ->decimal(
                    'montant',
                    12,
                    2
                )
                ->change();

        });
    }
};