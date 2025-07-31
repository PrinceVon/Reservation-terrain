<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Terrain;
use App\Models\Image;

class TerrainImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $terrains = Terrain::all();
        
        foreach ($terrains as $terrain) {
            // Vérifier si le terrain a déjà des images
            if ($terrain->images()->count() === 0) {
                // Ajouter une image par défaut
                $image = new Image([
                    'path' => 'images/GoduhCj8Qx3dxWoZe4sAv1iYXOWxacLEGDKFIr9t.webp'
                ]);
                $terrain->images()->save($image);
            }
        }
    }
}
