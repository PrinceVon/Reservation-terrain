<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Location;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les localités
        $lome = Location::where('name', 'Lomé')->first();
        $kara = Location::where('name', 'Kara')->first();

        // Mise à jour des admins locaux avec leur localité
        User::where('email', 'admin@gmail.com')->update([
            'role' => 'admin',
            'location_id' => $lome->id,
        ]);
        User::where('email', 'superadmin@gmail.com')->update([
            'role' => 'superadmin',
            'location_id' => null,
        ]);
        // Exemple d'un autre admin local pour Kara (à créer si besoin)
        // User::factory()->create([
        //     'name' => 'Admin Kara',
        //     'email' => 'adminkara@gmail.com',
        //     'role' => 'admin',
        //     'location_id' => $kara->id,
        // ]);
        // Mise à jour des clients (localité non obligatoire)
        User::where('email', 'jean@dupont.com')->update(['role' => 'client']);
        User::where('email', 'kalma@gmail.com')->update(['role' => 'client']);
        User::where('email', 'client@gmail.com')->update(['role' => 'client']);
    }
} 