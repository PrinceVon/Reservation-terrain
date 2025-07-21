<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Terrain;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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
        $annulees = $reservations->where('status', 'annulée')->count();
        $terminees = $reservations->where('status', 'terminée')->count();
        $total_depense = $reservations->whereIn('status', ['terminée', 'confirmée', 'à venir'])->sum('price');
        $prochaine = $reservations->whereIn('status', ['confirmée', 'à venir'])->filter(function($r) {
            return strtotime($r->date) >= strtotime(date('Y-m-d'));
        })->sortBy('date')->first();
        $nb_messages = \App\Models\Message::where('user_id', $user->id)->count();
        $paiements = $reservations->whereIn('status', ['terminée', 'confirmée'])->sortByDesc('date')->values();
        return response()->json([
            'reservations' => $reservations,
            'avis' => $avis,
            'annulees' => $annulees,
            'terminees' => $terminees,
            'total_depense' => $total_depense,
            'prochaine' => $prochaine,
            'nb_messages' => $nb_messages,
            'paiements' => $paiements,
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

    public function adminStats()
    {
        $admin = auth()->user();
        $locationId = $admin->location_id;

        // Réservations de la localité
        $reservations = Reservation::whereHas('terrain', function($q) use ($locationId) {
            $q->where('location_id', $locationId);
        });

        // Nombre total de réservations (tous statuts confondus)
        $totalReservations = $reservations->count();
        $totalCA = $reservations->sum('price');
        
        
        // Nombre de réservations acceptées (approuvée, payée, terminée)
        $accepted = (clone $reservations)->whereIn('status', ['approuvée', 'payée', 'terminée'])->count();
        // Nombre de réservations refusées
        $rejected = (clone $reservations)->where('status', 'rejetée')->count();

        // Debug : afficher les nombres pour vérification
        $accepted_count = $accepted;
        $rejected_count = $rejected;

        // Calcul des taux sur le TOTAL des réservations
        $tauxAcceptation = round(($accepted / ($rejected + $accepted)) * 100, 1);
        $tauxRefus = round(($rejected / ($rejected + $accepted)) * 100, 1);

        // Réservations par terrain (top 5)
        $byTerrain = Terrain::where('location_id', $locationId)
            ->withCount(['reservations' => function($q) {
                $q->whereIn('status', ['en attente', 'approuvée', 'terminée']);
            }])
            ->orderByDesc('reservations_count')
            ->take(5)
            ->get(['id', 'name', 'reservations_count']);

        // Réservations par mois (12 derniers mois)
        $byMonth = $reservations->selectRaw("TO_CHAR(date, 'YYYY-MM') as month, COUNT(*) as count")
            ->groupBy(DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->orderBy(DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->get();

        // Négociations
        $baseQuery = \App\Models\Reservation::whereHas('terrain', function($q) use ($locationId) {
            $q->where('location_id', $locationId);
        });

        $negociations = $baseQuery->where('status', 'en négociation')->count();
        

        return response()->json([
            'taux_acceptation' => $tauxAcceptation,
            'taux_refus' => $tauxRefus,
            'accepted_count' => $accepted_count,
            'rejected_count' => $rejected_count,
            'total_reservations' => $totalReservations,
            'total_ca' => $totalCA,
            'by_terrain' => $byTerrain,
            'by_month' => $byMonth,
            'negociations' => $negociations,
            
        ]);
    }
}
