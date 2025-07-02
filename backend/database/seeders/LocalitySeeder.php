<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocalitySeeder extends Seeder
{
    public function run(): void
    {
        Location::insert([
            ['name' => 'Lomé'],
            ['name' => 'Kara'],
        ]);
    }
} 