<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Image;
use App\Models\Terrain;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        $terrains = Terrain::all();
        foreach ($terrains as $terrain) {
            Image::create([
                'terrain_id' => $terrain->id,
                'path' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80',
            ]);
        }
    }
} 