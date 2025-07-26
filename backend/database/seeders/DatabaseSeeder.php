<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LocalitySeeder::class,
            UserSeeder::class, // inclut admins locaux, clients, superadmin
            TerrainSeeder::class,
            ImageSeeder::class,
            PriceHistorySeeder::class,
            ReservationSeeder::class,
            MessageSeeder::class,
            ReviewSeeder::class,
            AppReviewSeeder::class,
        ]);
    }
}
