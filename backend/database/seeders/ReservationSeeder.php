<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\User;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $client1 = User::where('email', 'jean@dupont.com')->first();
        $client2 = User::where('email', 'kalma@gmail.com')->first();
        $client3 = User::where('email', 'client@gmail.com')->first();
        $adminLome = User::where('email', 'admin@gmail.com')->first();
        $terrains = Terrain::all();

        $reservations = [
            [
                'user_id' => $client1->id,
                'terrain_id' => $terrains[0]->id,
                'admin_id' => $adminLome->id,
                'date' => now()->addDays(1)->toDateString(),
                'start_time' => '18:00:00',
                'end_time' => '20:00:00',
                'price' => 12000,
                'status' => 'en attente',
            ],
            [
                'user_id' => $client2->id,
                'terrain_id' => $terrains[1]->id,
                'admin_id' => null,
                'date' => now()->addDays(2)->toDateString(),
                'start_time' => '20:00:00',
                'end_time' => '22:00:00',
                'price' => 15000,
                'status' => 'en attente',
            ],
            [
                'user_id' => $client3->id,
                'terrain_id' => $terrains[2]->id,
                'admin_id' => $adminLome->id,
                'date' => now()->addDays(3)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'price' => 10000,
                'status' => 'approuvée',
            ],
            [
                'user_id' => $client1->id,
                'terrain_id' => $terrains[0]->id,
                'admin_id' => $adminLome->id,
                'date' => now()->subDays(5)->toDateString(),
                'start_time' => '18:00:00',
                'end_time' => '20:00:00',
                'price' => 12000,
                'status' => 'terminée',
            ],
            [
                'user_id' => $client2->id,
                'terrain_id' => $terrains[1]->id,
                'admin_id' => null,
                'date' => now()->subDays(10)->toDateString(),
                'start_time' => '20:00:00',
                'end_time' => '22:00:00',
                'price' => 15000,
                'status' => 'rejetée',
            ],
            [
                'user_id' => $client3->id,
                'terrain_id' => $terrains[2]->id,
                'admin_id' => $adminLome->id,
                'date' => now()->subDays(15)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'price' => 10000,
                'status' => 'terminée',
            ],
        ];

        foreach ($reservations as $data) {
            Reservation::create($data);
        }
    }
} 