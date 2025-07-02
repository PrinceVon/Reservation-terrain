<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Reservation;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = Reservation::where('status', 'terminée')->get();
        foreach ($reservations as $reservation) {
            Review::create([
                'user_id' => $reservation->user_id,
                'terrain_id' => $reservation->terrain_id,
                'rating' => rand(4, 5),
                'comment' => 'Super expérience, terrain conforme à la description.',
                'status' => 'approuvé',
            ]);
        }
    }
} 