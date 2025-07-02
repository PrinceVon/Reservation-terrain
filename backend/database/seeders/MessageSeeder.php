<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Carbon;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $adminLome = User::where('email', 'admin@gmail.com')->first();
        $client1 = User::where('email', 'jean@dupont.com')->first();
        $client2 = User::where('email', 'kalma@gmail.com')->first();
        $client3 = User::where('email', 'client@gmail.com')->first();
        $reservations = Reservation::all();

        foreach ($reservations as $reservation) {
            $date = Carbon::parse($reservation->date);
            // Message initial du client
            Message::create([
                'reservation_id' => $reservation->id,
                'user_id' => $reservation->user_id,
                'content' => 'Bonjour, je souhaite réserver ce terrain.',
                'created_at' => $date->copy()->subDays(1),
            ]);
            // Réponse admin (si admin_id défini)
            if ($reservation->admin_id) {
                Message::create([
                    'reservation_id' => $reservation->id,
                    'user_id' => $reservation->admin_id,
                    'content' => "Bonjour, réservation bien reçue, je m'en occupe.",
                    'created_at' => $date->copy()->subHours(12),
                ]);
            }
        }
    }
} 