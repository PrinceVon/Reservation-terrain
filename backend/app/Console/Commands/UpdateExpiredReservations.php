<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateExpiredReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:update-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Met à jour le statut des réservations passées en "annulée" si elles ne sont pas payées ou terminées';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Début de la mise à jour des réservations expirées...');

        // Récupérer toutes les réservations passées qui ne sont pas payées ou terminées
        $expiredReservations = Reservation::where('date', '<', Carbon::today())
            ->whereNotIn('status', ['payée', 'terminée', "rejetée", "annulée"])
            ->get();

        $count = 0;

        foreach ($expiredReservations as $reservation) {
            $oldStatus = $reservation->status;
            $reservation->status = 'annulée';
            $reservation->save();

            $count++;

            // Log de la modification
            Log::info("Réservation #{$reservation->id} mise à jour de '{$oldStatus}' vers 'annulée' (date passée: {$reservation->date})");

            $this->line("Réservation #{$reservation->id} mise à jour: {$oldStatus} → annulée");
        }

        $this->info("Mise à jour terminée. {$count} réservation(s) mise(s) à jour.");

        if ($count > 0) {
            $this->warn("Les réservations expirées ont été automatiquement annulées.");
        } else {
            $this->info("Aucune réservation expirée à mettre à jour.");
        }

        return 0;
    }
}
