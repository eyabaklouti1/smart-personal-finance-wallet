
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration VARCHAR vers JSON.
     */
    public function up(): void
    {
        // 1. Ajouter temporairement une colonne JSON nullable.
        Schema::table('users', function (Blueprint $table) {
            $table->json('role_json')->nullable();
        });

        // 2. Récupérer les utilisateurs existants.
        $users = DB::table('users')
            ->select('id', 'role')
            ->get();

        // 3. Convertir chaque rôle en tableau JSON.
        foreach ($users as $user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'role_json' => json_encode(
                        [$user->role],
                        JSON_THROW_ON_ERROR
                    ),
                ]);
        }

        // 4. Supprimer l'ancienne colonne VARCHAR.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // 5. Renommer la colonne JSON.
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_json', 'role');
        });
    }

    
/**
 * Retour arrière : JSON vers VARCHAR.
 */
public function down(): void
{
    // 1. Ajouter temporairement une colonne VARCHAR.
    Schema::table('users', function (Blueprint $table) {
        $table->string('role_varchar', 30)->nullable();
    });

    // 2. Récupérer les utilisateurs existants.
    $users = DB::table('users')
        ->select('id', 'role')
        ->get();

    // 3. Convertir le tableau JSON en rôle VARCHAR.
    foreach ($users as $user) {

        $roles = json_decode(
            $user->role,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        // Refuser un rollback qui entraînerait une perte de rôles.
        if (
            ! is_array($roles) ||
            ! array_is_list($roles) ||
            count($roles) !== 1 ||
            ! is_string($roles[0]) ||
            strlen($roles[0]) > 30
        ) {
            throw new RuntimeException(
                "Impossible de restaurer le rôle de l'utilisateur ID {$user->id} sans perte de données."
            );
        }

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'role_varchar' => $roles[0],
            ]);
    }

    // 4. Supprimer l'ancienne colonne JSON.
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });

    // 5. Restaurer la colonne VARCHAR.
    Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('role_varchar', 'role');
    });

    // 6. Restaurer les contraintes originales.
    DB::statement("
        ALTER TABLE users
        MODIFY COLUMN role VARCHAR(30)
        NOT NULL DEFAULT 'utilisateur'
    ");
}

};
