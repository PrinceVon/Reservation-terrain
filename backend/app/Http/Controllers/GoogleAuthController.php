<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $profilePicture = $googleUser->avatar ?? null;

            // Vérifier si l'utilisateur existe déjà
            $user = User::where('google_id', $googleUser->id)
                       ->orWhere('email', $googleUser->email)
                       ->first();

            if (!$user) {
                // Créer un nouvel utilisateur
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'profile_picture' => $profilePicture,
                    'password' => Hash::make(Str::random(16)), // Mot de passe aléatoire
                    'role' => 'client',
                    'is_active' => true,
                    'email_verified_at' => now(), // Email automatiquement vérifié via Google
                ]);
            } else {
                $updateData = [];
                if (!$user->google_id) {
                    $updateData['google_id'] = $googleUser->id;
                }
                // Toujours mettre à jour la photo Google si elle a changé
                if ($profilePicture && $user->profile_picture !== $profilePicture) {
                    $updateData['profile_picture'] = $profilePicture;
                }
                if (!empty($updateData)) {
                    $user->update($updateData);
                }
            }

            // Vérifier si l'utilisateur est actif
            if (!$user->is_active) {
                return redirect('http://localhost:5173/login?error=Votre compte est désactivé.');
            }

            // Créer le token d'authentification
            $token = $user->createToken('auth_token')->plainTextToken;

            // Rediriger vers le frontend avec le token
            return redirect("http://localhost:5173/login?token=$token");

        } catch (\Exception $e) {
            return redirect('http://localhost:5173/login?error=Erreur lors de la connexion Google.');
        }
    }
}
