<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppReview;
use App\Models\User;

class AppReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supprimer les avis existants pour éviter les doublons
        AppReview::truncate();
        
        // Récupérer quelques utilisateurs existants
        $users = User::where('role', 'client')->take(5)->get();
        
        if ($users->count() === 0) {
            // Créer un utilisateur de test si aucun n'existe
            $testUser = User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'role' => 'client',
                'email_verified_at' => now(),
            ]);
            
            $reviews = [
                [
                    'user_id' => $testUser->id,
                    'rating' => 5,
                    'comment' => 'Application excellente ! Réservation rapide et facile. Je recommande vivement.',
                    'status' => 'approuvé',
                ],
                [
                    'user_id' => $testUser->id,
                    'rating' => 4,
                    'comment' => 'Très pratique pour réserver des terrains. Interface claire et intuitive.',
                    'status' => 'approuvé',
                ],
                [
                    'user_id' => $testUser->id,
                    'rating' => 5,
                    'comment' => 'Parfait pour organiser nos matchs de foot. Paiement sécurisé et reçu détaillé.',
                    'status' => 'approuvé',
                ],
                [
                    'user_id' => $testUser->id,
                    'rating' => 3,
                    'comment' => 'Bonne application, mais pourrait avoir plus de terrains disponibles.',
                    'status' => 'approuvé',
                ],
            ];
        } else {
            // Créer des avis avec les utilisateurs existants
            $reviews = [];
            foreach ($users as $user) {
                $reviews[] = [
                    'user_id' => $user->id,
                    'rating' => rand(3, 5),
                    'comment' => $this->getRandomComment(),
                    'status' => 'approuvé',
                ];
            }
        }
        
        foreach ($reviews as $review) {
            AppReview::create($review);
        }
        
        echo "Created " . count($reviews) . " app reviews\n";
    }
    
    private function getRandomComment(): string
    {
        $comments = [
            'Application excellente ! Réservation rapide et facile.',
            'Très pratique pour réserver des terrains. Interface claire.',
            'Parfait pour organiser nos matchs de foot.',
            'Bonne application, terrains de qualité.',
            'Service client réactif et prix transparents.',
            'Facile à utiliser, je recommande !',
            'Paiement sécurisé et reçu détaillé.',
            'Terrains bien entretenus et horaires flexibles.',
            'Application moderne et intuitive.',
            'Excellent service, je suis très satisfait !'
        ];
        
        return $comments[array_rand($comments)];
    }
} 