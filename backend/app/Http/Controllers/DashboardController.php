<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Terrain;
use App\Models\Location;
use App\Models\User;

class DashboardController extends Controller
{
    // Dashboard client : historique, réservations en cours, avis
    public function client()
    {
        $user = Auth::user();
        if ($user->role !== 'client') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $reservations = Reservation::with('terrain')
            ->where('user_id', $user->id)
            ->orderByDesc('date')
            ->get();
        $avis = Review::where('user_id', $user->id)->with('terrain')->orderByDesc('created_at')->get();
        return response()->json([
            'reservations' => $reservations,
            'avis' => $avis,
        ]);
    }

    // Dashboard admin : terrains de la localité, réservations à valider, avis à modérer
    public function admin()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $terrains = Terrain::where('location_id', $user->location_id)->with('images')->get();
        $reservations = Reservation::whereHas('terrain', function($q) use ($user) {
            $q->where('location_id', $user->location_id);
        })->where('status', 'en attente')->with('user', 'terrain')->get();
        $avis = Review::whereHas('terrain', function($q) use ($user) {
            $q->where('location_id', $user->location_id);
        })->where('status', 'en attente')->with('user', 'terrain')->get();
        return response()->json([
            'terrains' => $terrains,
            'reservations_en_attente' => $reservations,
            'avis_a_moderer' => $avis,
        ]);
    }

    // Dashboard superadmin : stats globales, gestion admins, rapports
    public function superadmin()
    {
        $user = Auth::user();
        if ($user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $nb_users = User::where('role', 'client')->count();
        $nb_admins = User::where('role', 'admin')->count();
        $nb_superadmins = User::where('role', 'superadmin')->count();
        $nb_terrains = Terrain::count();
        $nb_reservations = Reservation::count();
        $revenus = Reservation::where('status', 'terminée')->sum('price');
        $admins = User::where('role', 'admin')->with('location')->get();
        $locations = Location::withCount('terrains')->get();
        return response()->json([
            'stats' => [
                'utilisateurs' => $nb_users,
                'admins' => $nb_admins,
                'superadmins' => $nb_superadmins,
                'terrains' => $nb_terrains,
                'reservations' => $nb_reservations,
                'revenus' => $revenus,
            ],
            'admins' => $admins,
            'localites' => $locations,
        ]);
    }
}
