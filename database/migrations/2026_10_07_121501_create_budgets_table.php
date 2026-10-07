<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {

            $table->id();


            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();


            $table
                ->foreignId('categorie_id')
                ->constrained('categories')
                ->restrictOnDelete();


            $table->decimal(
                'montant_limite',
                15,
                3
            );


            /*
             * Format :
             *
             * 2026-10
             * 2026-11
             * etc.
             */
            $table->string(
                'mois',
                7
            );


            $table->timestamps();

            $table->softDeletes();


            /*
             * Optimise les recherches par
             * utilisateur + catégorie + mois.
             */
            $table->index(
                [
                    'user_id',
                    'categorie_id',
                    'mois',
                ],
                'budgets_user_category_month_index'
            );

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};