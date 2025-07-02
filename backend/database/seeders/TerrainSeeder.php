<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Terrain;
use App\Models\Location;

class TerrainSeeder extends Seeder
{
    public function run(): void
    {
        $lome = Location::where('name', 'Lomé')->first();
        $kara = Location::where('name', 'Kara')->first();

        Terrain::insert([
            [
                'name' => 'Stade Municipal Lomé',
                'location_id' => $lome->id,
                'description' => 'Grand terrain synthétique au centre de Lomé',
                'day_price' => 12000,
                'night_price' => 15000,
            ],
            [
                'name' => 'Complexe Sportif Kara',
                'location_id' => $kara->id,
                'description' => 'Terrain polyvalent à Kara',
                'day_price' => 10000,
                'night_price' => 13000,
            ],
            [
                'name' => 'Terrain Annexe Lomé',
                'location_id' => $lome->id,
                'description' => 'Petit terrain pour 5/7 joueurs',
                'day_price' => 9000,
                'night_price' => 11000,
            ],
        ]);
    }
} 