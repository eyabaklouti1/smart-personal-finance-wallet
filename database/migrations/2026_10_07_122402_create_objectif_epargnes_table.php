<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'objectifs_epargne',
            function (Blueprint $table) {

                $table->id();


                $table
                    ->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();


                $table->string(
                    'nom',
                    120
                );


                $table->decimal(
                    'montant_cible',
                    15,
                    3
                );


                /*
                 * Commence obligatoirement à 0.
                 *
                 * L'utilisateur ne pourra pas le
                 * modifier directement.
                 */
                $table
                    ->decimal(
                        'montant_actuel',
                        15,
                        3
                    )
                    ->default(0);


                $table->date(
                    'date_limite'
                );


                $table->timestamps();

                $table->softDeletes();


                $table->index([
                    'user_id',
                    'date_limite',
                ]);

            }
        );
    }


    public function down(): void
    {
        Schema::dropIfExists(
            'objectifs_epargne'
        );
    }
};