<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pour PostgreSQL, nous devons d'abord supprimer la contrainte existante
        // puis recréer la colonne avec les nouvelles valeurs
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        
        // Mettre à jour la colonne status avec les nouvelles valeurs
        DB::statement("ALTER TABLE subscriptions ALTER COLUMN status TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'active', 'inactive', 'cancelled', 'terminated'))");
        DB::statement("ALTER TABLE subscriptions ALTER COLUMN status SET DEFAULT 'en attente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir aux anciennes valeurs
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        DB::statement("ALTER TABLE subscriptions ALTER COLUMN status TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('active', 'inactive', 'cancelled'))");
        DB::statement("ALTER TABLE subscriptions ALTER COLUMN status SET DEFAULT 'active'");
    }
};
