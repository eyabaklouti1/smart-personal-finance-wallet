<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'transactions',
            function (Blueprint $table) {

                /*
                 * Toutes les transactions
                 * déjà existantes deviennent
                 * automatiquement MANUELLE.
                 */
                $table
                    ->string(
                        'origine',
                        30
                    )
                    ->default('manuelle')
                    ->after('type')
                    ->index();


                /*
                 * NULL pour une transaction normale.
                 *
                 * ID de l'objectif pour une opération
                 * d'épargne / retrait / restitution.
                 */
                $table
                    ->foreignId(
                        'objectif_epargne_id'
                    )
                    ->nullable()
                    ->after('categorie_id')
                    ->constrained(
                        'objectifs_epargne'
                    )
                    ->restrictOnDelete();


                /*
                 * Index utile pour les calculs
                 * des budgets.
                 */
                $table->index(
                    [
                        'user_id',
                        'categorie_id',
                        'date',
                    ],
                    'transactions_budget_lookup_index'
                );

            }
        );
    }


    public function down(): void
    {
        Schema::table(
            'transactions',
            function (Blueprint $table) {

                $table->dropIndex(
                    'transactions_budget_lookup_index'
                );


                $table->dropConstrainedForeignId(
                    'objectif_epargne_id'
                );


                $table->dropColumn(
                    'origine'
                );

            }
        );
    }
};