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
        // D'abord, supprimer les contraintes existantes
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
        
        // Ensuite, mettre à jour les données existantes dans subscriptions
        DB::table('subscriptions')
            ->where('status', 'en_attente')
            ->update(['status' => 'en attente']);
        
        // Mettre à jour les données existantes dans reservations
        DB::table('reservations')
            ->where('status', 'en_attente')
            ->update(['status' => 'en attente']);
        
        // Recréer les contraintes avec les bonnes valeurs
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'active', 'inactive', 'cancelled', 'terminated'))");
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
        
        // Remettre les données à l'ancien format
        DB::table('subscriptions')
            ->where('status', 'en attente')
            ->update(['status' => 'en_attente']);
        
        DB::table('reservations')
            ->where('status', 'en attente')
            ->update(['status' => 'en_attente']);
        
        // Recréer les anciennes contraintes
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en_attente', 'active', 'inactive', 'cancelled', 'terminated'))");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
    }
};
