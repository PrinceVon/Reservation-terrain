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
        DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
        
        // Mettre à jour la colonne status avec les nouvelles valeurs
        DB::statement("ALTER TABLE reservations ALTER COLUMN status TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'active', 'inactive', 'cancelled', 'terminated', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
        DB::statement("ALTER TABLE reservations ALTER COLUMN status SET DEFAULT 'en attente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir aux anciennes valeurs
        DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
        DB::statement("ALTER TABLE reservations ALTER COLUMN status TYPE VARCHAR(20)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
        DB::statement("ALTER TABLE reservations ALTER COLUMN status SET DEFAULT 'en attente'");
    }
};
