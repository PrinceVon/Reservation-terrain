<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\PriceHistory;

class PriceHistorySeeder extends Seeder
{
    public function run(): void
    {
        $reservations = Reservation::all();
        foreach ($reservations as $reservation) {
            PriceHistory::create([
                'reservation_id' => $reservation->id,
                'old_price' => null,
                'new_price' => $reservation->price,
            ]);
        }
    }
} 