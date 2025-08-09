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
        // Supprimer la contrainte existante
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        
        // Mettre à jour les données existantes
        DB::table('subscriptions')
            ->where('status', 'active')
            ->update(['status' => 'approuvée']);
            
        DB::table('subscriptions')
            ->where('status', 'inactive')
            ->update(['status' => 'annulée']);
            
        DB::table('subscriptions')
            ->where('status', 'cancelled')
            ->update(['status' => 'rejetée']);
            
        DB::table('subscriptions')
            ->where('status', 'terminated')
            ->update(['status' => 'terminée']);
        
        // Recréer la contrainte avec les nouveaux statuts
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'en négociation', 'payée', 'annulée'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer la contrainte
        DB::statement('ALTER TABLE subscriptions DROP CONSTRAINT IF EXISTS subscriptions_status_check');
        
        // Remettre les données à l'ancien format
        DB::table('subscriptions')
            ->where('status', 'approuvée')
            ->update(['status' => 'active']);
            
        DB::table('subscriptions')
            ->where('status', 'annulée')
            ->update(['status' => 'inactive']);
            
        DB::table('subscriptions')
            ->where('status', 'rejetée')
            ->update(['status' => 'cancelled']);
            
        DB::table('subscriptions')
            ->where('status', 'terminée')
            ->update(['status' => 'terminated']);
        
        // Recréer l'ancienne contrainte
        DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_check CHECK (status IN ('en attente', 'active', 'inactive', 'cancelled', 'terminated'))");
    }
};
