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
        // Supprimer les contraintes existantes
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
        
        // Recréer les contraintes avec les bonnes valeurs
        // Subscriptions: mêmes statuts que les réservations
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
        
        // Reservations: statuts originaux des réservations
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les contraintes
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
        
        // Recréer les anciennes contraintes (si nécessaire)
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
    }
};
