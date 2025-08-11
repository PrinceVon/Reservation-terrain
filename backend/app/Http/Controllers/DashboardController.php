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
        
        // Statistiques détaillées par statut
        $total_reservations = $reservations->count();
        $en_attente = $reservations->where('status', 'en attente')->count();
        $approuvees = $reservations->where('status', 'approuvée')->count();
        $payees = $reservations->where('status', 'payée')->count();
        $terminees = $reservations->where('status', 'terminée')->count();
        $en_negociation = $reservations->where('status', 'en négociation')->count();
        $rejetees = $reservations->where('status', 'rejetée')->count();
        $annulees = $reservations->where('status', 'annulée')->count();
        
        // Statistiques financières améliorées
        $total_depense_payee = $reservations->whereIn('status', ['terminée', 'payée'])->sum('price');
        $total_depense_en_cours = $reservations->whereIn('status', ['approuvée', 'en négociation'])->sum('price');
        $moyenne_par_reservation = $total_reservations > 0 ? round($total_depense_payee / $total_reservations, 0) : 0;
        
        // Réservations à venir (approuvées et payées)
        $prochaine = $reservations->whereIn('status', ['approuvée', 'payée'])->filter(function($r) {
            return strtotime($r->date) >= strtotime(date('Y-m-d'));
        })->sortBy('date')->first();
        
        // Compteurs pour réservations à venir
        $a_venir = $reservations->whereIn('status', ['approuvée', 'payée'])->filter(function($r) {
            return strtotime($r->date) >= strtotime(date('Y-m-d'));
        })->count();
        
        // Taux de réussite (réservations terminées et payées vs total finalisées)
        $reservations_finalisees = $terminees + $payees + $rejetees + $annulees;
        $taux_reussite = $reservations_finalisees > 0 ? round((($terminees + $payees) / $reservations_finalisees) * 100, 1) : 0;
        
        $nb_messages = \App\Models\Message::where('user_id', $user->id)->count();
        
        // Historique des paiements: réservations terminées et payées avec pagination
        $paiements = $reservations->whereIn('status', ['terminée', 'payée'])->sortByDesc('date')->values();
        $total_paiements = $paiements->count();
        $paiements_pages = ceil($total_paiements / 5); // 5 par page
        return response()->json([
            'reservations' => $reservations,
            'avis' => $avis,
            'total_reservations' => $total_reservations,
            'en_attente' => $en_attente,
            'approuvees' => $approuvees,
            'payees' => $payees,
            'terminees' => $terminees,
            'en_negociation' => $en_negociation,
            'rejetees' => $rejetees,
            'annulees' => $annulees,
            'total_depense_payee' => $total_depense_payee,
            'total_depense_en_cours' => $total_depense_en_cours,
            'moyenne_par_reservation' => $moyenne_par_reservation,
            'prochaine' => $prochaine,
            'a_venir' => $a_venir,
            'taux_reussite' => $taux_reussite,
            'nb_messages' => $nb_messages,
            'paiements' => $paiements,
            'total_paiements' => $total_paiements,
            'paiements_pages' => $paiements_pages,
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
        
        // Statistiques utilisateurs
        $nb_users = User::where('role', 'client')->count();
        $nb_admins = User::where('role', 'admin')->count();
        $nb_superadmins = User::where('role', 'superadmin')->count();
        $nb_terrains = Terrain::count();
        $nb_reservations = Reservation::count();
        
        // Statistiques détaillées des réservations
        $reservationsEnAttente = Reservation::where('status', 'en attente')->count();
        $reservationsApprouvees = Reservation::where('status', 'approuvée')->count();
        $reservationsPayees = Reservation::where('status', 'payée')->count();
        $reservationsRejetees = Reservation::where('status', 'rejetée')->count();
        $reservationsTerminees = Reservation::where('status', 'terminée')->count();
        $reservationsNegociation = Reservation::where('status', 'en négociation')->count();
        
        // Chiffres d'affaires
        $totalCA = Reservation::where('status', '!=', 'rejetée')->sum('price');
        $caPaye = Reservation::whereIn('status', ['payée', 'terminée'])->sum('price');
        $caApprouve = Reservation::whereIn('status', ['approuvée', 'payée', 'terminée'])->sum('price');
        
        // Calcul des taux (seulement pour les réservations qui ont été traitées)
        $reservationsTraitees = $reservationsApprouvees + $reservationsRejetees;
        $tauxAcceptation = $reservationsTraitees > 0 ? round(($reservationsApprouvees / $reservationsTraitees) * 100, 1) : 0;
        $tauxRefus = $reservationsTraitees > 0 ? round(($reservationsRejetees / $reservationsTraitees) * 100, 1) : 0;
        
        $admins = User::where('role', 'admin')->with('location')->get();
        $locations = Location::withCount('terrains')->get();
        
        return response()->json([
            'stats' => [
                'utilisateurs' => $nb_users,
                'admins' => $nb_admins,
                'superadmins' => $nb_superadmins,
                'terrains' => $nb_terrains,
                'reservations' => $nb_reservations,
                'total_ca' => $totalCA,
                'ca_paye' => $caPaye,
                'ca_approuve' => $caApprouve,
                'reservations_en_attente' => $reservationsEnAttente,
                'reservations_approuvees' => $reservationsApprouvees,
                'reservations_payees' => $reservationsPayees,
                'reservations_rejetees' => $reservationsRejetees,
                'reservations_terminees' => $reservationsTerminees,
                'reservations_negociation' => $reservationsNegociation,
                'taux_acceptation' => $tauxAcceptation,
                'taux_refus' => $tauxRefus,
            ],
            'admins' => $admins,
            'localites' => $locations,
        ]);
    }

    public function adminStats()
    {
        $admin = auth()->user();
        $locationId = $admin->location_id;

        // Base query pour les réservations de la localité
        $baseQuery = Reservation::whereHas('terrain', function($q) use ($locationId) {
            $q->where('location_id', $locationId);
        });

        // Statistiques de base
        $totalReservations = $baseQuery->count();
        $reservationsEnAttente = (clone $baseQuery)->where('status', 'en attente')->count();
        $reservationsApprouvees = (clone $baseQuery)->where('status', 'approuvée')->count();
        $reservationsPayees = (clone $baseQuery)->where('status', 'payée')->count();
        $reservationsRejetees = (clone $baseQuery)->where('status', 'rejetée')->count();
        $reservationsTerminees = (clone $baseQuery)->where('status', 'terminée')->count();
        $reservationsNegociation = (clone $baseQuery)->where('status', 'en négociation')->count();
        $reservationsAnnulees = (clone $baseQuery)->where('status', 'annulée')->count();

        // Chiffres d'affaires
        $totalCA = (clone $baseQuery)->where('status', '!=', 'rejetée')->sum('price');
        $caPaye = (clone $baseQuery)->whereIn('status', ['payée', 'terminée'])->sum('price');
        $caApprouve = (clone $baseQuery)->whereIn('status', ['approuvée', 'payée', 'terminée'])->sum('price');

        // Calcul des taux (seulement pour les réservations qui ont été traitées)
        $reservationsTraitees = $reservationsApprouvees + $reservationsRejetees;
        $tauxAcceptation = $reservationsTraitees > 0 ? round(($reservationsApprouvees / $reservationsTraitees) * 100, 1) : 0;
        $tauxRefus = $reservationsTraitees > 0 ? round(($reservationsRejetees / $reservationsTraitees) * 100, 1) : 0;

        // Réservations par terrain (top 5)
        $byTerrain = Terrain::where('location_id', $locationId)
            ->withCount(['reservations' => function($q) {
                $q->whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
            }])
            ->orderByDesc('reservations_count')
            ->take(5)
            ->get(['id', 'name', 'reservations_count']);

        // Réservations par mois (12 derniers mois)
        $byMonth = (clone $baseQuery)
            ->selectRaw("TO_CHAR(date, 'YYYY-MM') as month, COUNT(*) as count")
            ->groupBy(DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->orderBy(DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->get();

        // Statistiques détaillées par statut
        $statsByStatus = [
            'en attente' => $reservationsEnAttente,
            'approuvée' => $reservationsApprouvees,
            'payée' => $reservationsPayees,
            'rejetée' => $reservationsRejetees,
            'terminée' => $reservationsTerminees,
            'en négociation' => $reservationsNegociation,
            'annulée' => $reservationsAnnulees,
        ];

        return response()->json([
            // Statistiques de base
            'total_reservations' => $totalReservations,
            'reservations_en_attente' => $reservationsEnAttente,
            'reservations_approuvees' => $reservationsApprouvees,
            'reservations_payees' => $reservationsPayees,
            'reservations_rejetees' => $reservationsRejetees,
            'reservations_terminees' => $reservationsTerminees,
            'reservations_negociation' => $reservationsNegociation,
            'reservations_annulees' => $reservationsAnnulees,
            
            // Chiffres d'affaires
            'total_ca' => $totalCA,
            'ca_paye' => $caPaye,
            'ca_approuve' => $caApprouve,
            
            // Taux
            'taux_acceptation' => $tauxAcceptation,
            'taux_refus' => $tauxRefus,
            
            // Données pour les graphiques
            'by_terrain' => $byTerrain,
            'by_month' => $byMonth,
            'stats_by_status' => $statsByStatus,
        ]);
    }

    public function superadminStats()
    {
        // Base query pour toutes les réservations
        $baseQuery = \App\Models\Reservation::query();

        // Statistiques de base
        $totalReservations = $baseQuery->count();
        $reservationsEnAttente = (clone $baseQuery)->where('status', 'en attente')->count();
        $reservationsApprouvees = (clone $baseQuery)->where('status', 'approuvée')->count();
        $reservationsPayees = (clone $baseQuery)->where('status', 'payée')->count();
        $reservationsRejetees = (clone $baseQuery)->where('status', 'rejetée')->count();
        $reservationsTerminees = (clone $baseQuery)->where('status', 'terminée')->count();
        $reservationsNegociation = (clone $baseQuery)->where('status', 'en négociation')->count();
        $reservationsAnnulees = (clone $baseQuery)->where('status', 'annulée')->count();

        // Chiffres d'affaires
        $totalCA = (clone $baseQuery)->where('status', '!=', 'rejetée')->sum('price');
        $caPaye = (clone $baseQuery)->whereIn('status', ['payée', 'terminée'])->sum('price');
        $caApprouve = (clone $baseQuery)->whereIn('status', ['approuvée', 'payée', 'terminée'])->sum('price');

        // Calcul des taux (seulement pour les réservations qui ont été traitées)
        $reservationsTraitees = $reservationsApprouvees + $reservationsRejetees;
        $tauxAcceptation = $reservationsTraitees > 0 ? round(($reservationsApprouvees / $reservationsTraitees) * 100, 1) : 0;
        $tauxRefus = $reservationsTraitees > 0 ? round(($reservationsRejetees / $reservationsTraitees) * 100, 1) : 0;

        // Statistiques par statut
        $reservationsByStatus = [
            'en attente' => $reservationsEnAttente,
            'approuvée' => $reservationsApprouvees,
            'payée' => $reservationsPayees,
            'rejetée' => $reservationsRejetees,
            'terminée' => $reservationsTerminees,
            'en négociation' => $reservationsNegociation,
            'annulée' => $reservationsAnnulees,
        ];

        // Réservations par mois
        $reservationsByMonth = (clone $baseQuery)
            ->selectRaw("TO_CHAR(date, 'YYYY-MM') as month, COUNT(*) as count")
            ->groupBy(\DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->orderBy(\DB::raw("TO_CHAR(date, 'YYYY-MM')"))
            ->get();

        // Top terrains
        $topTerrains = \App\Models\Terrain::withCount(['reservations' => function($q) {
            $q->whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
        }])
        ->orderByDesc('reservations_count')
        ->take(5)
        ->get(['id', 'name', 'reservations_count']);

        // Top localités
        $topLocations = \App\Models\Location::withCount('terrains')
            ->orderByDesc('terrains_count')
            ->take(5)
            ->get(['id', 'name', 'terrains_count']);

        // Statistiques utilisateurs
        $clients = \App\Models\User::where('role', 'client')->count();
        $admins = \App\Models\User::where('role', 'admin')->count();
        $superadmins = \App\Models\User::where('role', 'superadmin')->count();
        $terrains = \App\Models\Terrain::count();
        $locations = \App\Models\Location::count();

        return response()->json([
            // Statistiques de base
            'total_reservations' => $totalReservations,
            'reservations_en_attente' => $reservationsEnAttente,
            'reservations_approuvees' => $reservationsApprouvees,
            'reservations_payees' => $reservationsPayees,
            'reservations_rejetees' => $reservationsRejetees,
            'reservations_terminees' => $reservationsTerminees,
            'reservations_negociation' => $reservationsNegociation,
            'reservations_annulees' => $reservationsAnnulees,
            
            // Chiffres d'affaires
            'total_ca' => $totalCA,
            'ca_paye' => $caPaye,
            'ca_approuve' => $caApprouve,
            
            // Taux
            'taux_acceptation' => $tauxAcceptation,
            'taux_refus' => $tauxRefus,
            
            // Données pour les graphiques
            'reservations_by_status' => $reservationsByStatus,
            'reservations_by_month' => $reservationsByMonth,
            'top_terrains' => $topTerrains,
            'top_locations' => $topLocations,
            
            // Statistiques utilisateurs
            'clients' => $clients,
            'admins' => $admins,
            'superadmins' => $superadmins,
            'terrains' => $terrains,
            'locations' => $locations,
        ]);
    }

    public function superadminCalendar(Request $request)
    {
        $status = $request->query('status');
        $location_id = $request->query('location_id');
        
        $query = \App\Models\Reservation::with(['terrain', 'user'])
            ->whereIn('status', ['en attente', 'approuvée', 'payée']);
            
        // Filtre par statut
        if ($status && in_array($status, ['en attente', 'approuvée', 'payée'])) {
            $query->where('status', $status);
        }
        
        // Filtre par localité
        if ($location_id) {
            $query->whereHas('terrain', function($q) use ($location_id) {
                $q->where('location_id', $location_id);
            });
        }
        
        $reservations = $query->orderBy('date')
            ->orderBy('start_time')
            ->get();

        // Générer une couleur unique par terrain
        $terrainColors = [];
        $colorPalette = ['#22c55e', '#3b82f6', '#f59e42', '#eab308', '#ef4444', '#a21caf', '#0ea5e9', '#f43f5e', '#14b8a6', '#facc15'];
        $colorIdx = 0;
        
        foreach ($reservations as $res) {
            $tid = $res->terrain->id;
            if (!isset($terrainColors[$tid])) {
                $terrainColors[$tid] = $colorPalette[$colorIdx % count($colorPalette)];
                $colorIdx++;
            }
        }

        // Créer des événements uniques en évitant les doublons
        $events = [];
        $seenEvents = [];

        foreach ($reservations as $res) {
            // Créer une clé unique pour identifier les doublons
            $eventKey = $res->terrain_id . '-' . $res->date . '-' . $res->start_time . '-' . $res->end_time;
            
            // Si cet événement n'a pas déjà été vu, l'ajouter
            if (!in_array($eventKey, $seenEvents)) {
                $seenEvents[] = $eventKey;
                
                // Compter le nombre de réservations similaires pour ce créneau
                $similarReservations = $reservations->filter(function($r) use ($res) {
                    return $r->terrain_id == $res->terrain_id && 
                           $r->date == $res->date && 
                           $r->start_time == $res->start_time && 
                           $r->end_time == $res->end_time;
                });
                
                $title = $res->terrain->name . ' - ' . $res->user->name;
                if ($similarReservations->count() > 1) {
                    $title .= ' (' . $similarReservations->count() . ' réservations)';
                }
                
                $events[] = [
                'id' => $res->id,
                    'title' => $title,
                'start' => $res->date . 'T' . $res->start_time,
                'end' => $res->date . 'T' . $res->end_time,
                'terrain_id' => $res->terrain->id,
                'terrain' => $res->terrain->name,
                'client' => $res->user->name,
                'status' => $res->status,
                'color' => $terrainColors[$res->terrain->id],
                    'count' => $similarReservations->count(),
            ];
            }
        }

        return response()->json($events);
    }

    public function adminCalendar(Request $request)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un admin
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Accès refusé'], 403);
        }
        
        $status = $request->query('status');
        $terrain_id = $request->query('terrain_id');
        
        // Récupérer les réservations de la localité de l'admin
        $query = \App\Models\Reservation::with(['terrain', 'user'])
            ->whereIn('status', ['en attente', 'approuvée', 'payée'])
            ->whereHas('terrain', function($q) use ($user) {
                $q->where('location_id', $user->location_id);
            });
            
        // Filtre par statut
        if ($status && in_array($status, ['en attente', 'approuvée', 'payée'])) {
            $query->where('status', $status);
        }
        
        // Filtre par terrain
        if ($terrain_id) {
            $query->where('terrain_id', $terrain_id);
        }
        
        $reservations = $query->orderBy('date')
            ->orderBy('start_time')
            ->get();

        // Générer une couleur unique par terrain
        $terrainColors = [];
        $colorPalette = ['#22c55e', '#3b82f6', '#f59e42', '#eab308', '#ef4444', '#a21caf', '#0ea5e9', '#f43f5e', '#14b8a6', '#facc15'];
        $colorIdx = 0;
        
        foreach ($reservations as $res) {
            $tid = $res->terrain->id;
            if (!isset($terrainColors[$tid])) {
                $terrainColors[$tid] = $colorPalette[$colorIdx % count($colorPalette)];
                $colorIdx++;
            }
        }

        // Créer des événements uniques en évitant les doublons
        $events = [];
        $seenEvents = [];

        foreach ($reservations as $res) {
            // Créer une clé unique pour identifier les doublons
            $eventKey = $res->terrain_id . '-' . $res->date . '-' . $res->start_time . '-' . $res->end_time;
            
            // Si cet événement n'a pas déjà été vu, l'ajouter
            if (!in_array($eventKey, $seenEvents)) {
                $seenEvents[] = $eventKey;
                
                // Compter le nombre de réservations similaires pour ce créneau
                $similarReservations = $reservations->filter(function($r) use ($res) {
                    return $r->terrain_id == $res->terrain_id && 
                           $r->date == $res->date && 
                           $r->start_time == $res->start_time && 
                           $r->end_time == $res->end_time;
                });
                
                $title = $res->terrain->name . ' - ' . $res->user->name;
                if ($similarReservations->count() > 1) {
                    $title .= ' (' . $similarReservations->count() . ' réservations)';
                }
                
                $events[] = [
                    'id' => $res->id,
                    'title' => $title,
                    'start' => $res->date . 'T' . $res->start_time,
                    'end' => $res->date . 'T' . $res->end_time,
                    'terrain_id' => $res->terrain->id,
                    'terrain' => $res->terrain->name,
                    'client' => $res->user->name,
                    'status' => $res->status,
                    'color' => $terrainColors[$res->terrain->id],
                    'count' => $similarReservations->count(),
                ];
            }
        }

        return response()->json($events);
    }
}
