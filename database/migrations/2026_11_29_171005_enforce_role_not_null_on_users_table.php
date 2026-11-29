
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Garantir que le rôle ne peut pas être NULL.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // Compatibilité avec SQLite pour les tests.
            Schema::table('users', function (Blueprint $table) {
                $table->json('role')->nullable(false)->change();
            });

            return;
        }

        // MySQL : imposer NOT NULL.
        DB::statement(
            'ALTER TABLE users MODIFY COLUMN role JSON NOT NULL'
        );
    }

    /**
     * Retour arrière : autoriser NULL.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('users', function (Blueprint $table) {
                $table->json('role')->nullable()->change();
            });

            return;
        }

        DB::statement(
            'ALTER TABLE users MODIFY COLUMN role JSON NULL'
        );
    }
};
