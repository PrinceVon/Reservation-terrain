<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Location;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les localités
        $adidogome = Location::where('name', 'Adidogome')->first();
        $djidjole = Location::where('name', 'Djidjolé')->first();

        // Compte Superadmin
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => Carbon::now(),
                'is_active' => true,
                'location_id' => null,
            ]
        );

        // Compte Admin Adidogome
        User::updateOrCreate(
            ['email' => 'admin_adidogome@example.com'],
            [
                'name' => 'Admin Adidogome',
                'email' => 'admin_adidogome@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => Carbon::now(),
                'is_active' => true,
                'location_id' => $adidogome ? $adidogome->id : null,
            ]
        );

        // Compte Admin Djidjolé
        User::updateOrCreate(
            ['email' => 'admin_djidjole@example.com'],
            [
                'name' => 'Admin Djidjolé',
                'email' => 'admin_djidjole@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => Carbon::now(),
                'is_active' => true,
                'location_id' => $djidjole ? $djidjole->id : null,
            ]
        );

        // Comptes Clients
        $clients = [
            [
                'name' => 'Client Test',
                'email' => 'client@example.com',
                'location_id' => $adidogome ? $adidogome->id : null,
            ],
            [
                'name' => 'Jean Dupont',
                'email' => 'jean@dupont.com',
                'location_id' => $djidjole ? $djidjole->id : null,
            ],
            [
                'name' => 'Kalma Client',
                'email' => 'kalma@gmail.com',
                'location_id' => $adidogome ? $adidogome->id : null,
            ],
            [
                'name' => 'Client Générique',
                'email' => 'client@gmail.com',
                'location_id' => null,
            ],
        ];

        foreach ($clients as $client) {
            User::updateOrCreate(
                ['email' => $client['email']],
                [
                    'name' => $client['name'],
                    'email' => $client['email'],
                    'password' => Hash::make('password'),
                    'role' => 'client',
                    'email_verified_at' => Carbon::now(),
                    'is_active' => true,
                    'location_id' => $client['location_id'],
                ]
            );
        }

        // Comptes de test supplémentaires
        $additionalClients = [
            [
                'name' => 'Test Client 1',
                'email' => 'test1@example.com',
                'location_id' => $adidogome ? $adidogome->id : null,
            ],
            [
                'name' => 'Test Client 2',
                'email' => 'test2@example.com',
                'location_id' => $djidjole ? $djidjole->id : null,
            ],
            [
                'name' => 'Test Client 3',
                'email' => 'test3@example.com',
                'location_id' => null,
            ],
        ];

        foreach ($additionalClients as $client) {
            User::updateOrCreate(
                ['email' => $client['email']],
                [
                    'name' => $client['name'],
                    'email' => $client['email'],
                    'password' => Hash::make('password'),
                    'role' => 'client',
                    'email_verified_at' => Carbon::now(),
                    'is_active' => true,
                    'location_id' => $client['location_id'],
                ]
            );
        }

        $this->command->info('Comptes de test créés avec succès !');
        $this->command->info('Tous les comptes ont email_verified_at rempli pour éviter les redirections.');
        $this->command->info('');
        $this->command->info('Comptes disponibles :');
        $this->command->info('Superadmin: superadmin@example.com / password');
        $this->command->info('Admin Adidogome: admin_adidogome@example.com / password');
        $this->command->info('Admin Djidjolé: admin_djidjole@example.com / password');
        $this->command->info('Client: client@example.com / password');
        $this->command->info('Test 1: test1@example.com / password');
        $this->command->info('Test 2: test2@example.com / password');
        $this->command->info('Test 3: test3@example.com / password');
    }
}
