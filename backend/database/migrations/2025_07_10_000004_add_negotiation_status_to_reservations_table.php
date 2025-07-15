<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'en négociation', 'approuvée', 'rejetée', 'terminée', 'payée'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('en attente', 'approuvée', 'rejetée', 'terminée', 'payée'))");
    }
}; 