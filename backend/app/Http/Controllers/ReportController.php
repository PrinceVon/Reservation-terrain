<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Location;
use App\Models\Terrain;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Générer un rapport (par mois, par localité)
    public function index(Request $request)
    {
        $mois = $request->query('mois'); // format YYYY-MM
        $location_id = $request->query('location_id');
        
        // Base query pour toutes les réservations (sauf rejetées)
        $query = Reservation::whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
        
        if ($mois) {
            $query->whereMonth('date', Carbon::parse($mois.'-01')->month)
                  ->whereYear('date', Carbon::parse($mois.'-01')->year);
        }
        
        if ($location_id) {
            $query->whereHas('terrain', function($q) use ($location_id) {
                $q->where('location_id', $location_id);
            });
        }

        // Statistiques générales
        $totalReservations = (clone $query)->count();
        $revenus = (clone $query)->sum('price');
        $revenusPayes = (clone $query)->whereIn('status', ['payée', 'terminée'])->sum('price');
        
        // Réservations par statut
        $reservationsEnAttente = (clone $query)->where('status', 'en attente')->count();
        $reservationsApprouvees = (clone $query)->where('status', 'approuvée')->count();
        $reservationsPayees = (clone $query)->where('status', 'payée')->count();
        $reservationsTerminees = (clone $query)->where('status', 'terminée')->count();
        
        // Statistiques par terrain
        $terrainsQuery = Terrain::when($location_id, function($q) use ($location_id) {
            $q->where('location_id', $location_id);
        });
        
        $totalTerrains = $terrainsQuery->count();
        $terrainsUtilises = $terrainsQuery->whereHas('reservations', function($q) use ($mois) {
            $q->whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
            if ($mois) {
                $q->whereMonth('date', Carbon::parse($mois.'-01')->month)
                  ->whereYear('date', Carbon::parse($mois.'-01')->year);
            }
        })->count();
        
        // Top terrains par revenus
        $topTerrains = $terrainsQuery->withSum(['reservations' => function($q) use ($mois) {
            $q->whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
            if ($mois) {
                $q->whereMonth('date', Carbon::parse($mois.'-01')->month)
                  ->whereYear('date', Carbon::parse($mois.'-01')->year);
            }
        }], 'price')
        ->orderByDesc('reservations_sum_price')
        ->take(5)
        ->get(['id', 'name', 'reservations_sum_price']);
        
        // Statistiques par localité
        $localites = Location::withCount(['terrains' => function($q) use ($mois) {
            $q->whereHas('reservations', function($r) use ($mois) {
                $r->whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée']);
                if ($mois) {
                    $r->whereMonth('date', Carbon::parse($mois.'-01')->month)
                      ->whereYear('date', Carbon::parse($mois.'-01')->year);
                }
            });
        }])
        ->get(['id', 'name', 'terrains_count']);
        
        // Calculer les revenus par localité manuellement
        foreach ($localites as $localite) {
            $revenusLocalite = Reservation::whereIn('status', ['en attente', 'approuvée', 'payée', 'terminée'])
                ->whereHas('terrain', function($q) use ($localite) {
                    $q->where('location_id', $localite->id);
                });
            
            if ($mois) {
                $revenusLocalite->whereMonth('date', Carbon::parse($mois.'-01')->month)
                               ->whereYear('date', Carbon::parse($mois.'-01')->year);
            }
            
            $localite->revenus = $revenusLocalite->sum('price');
        }
        
        // Trier par revenus décroissants
        $localites = $localites->sortByDesc('revenus');
        
        $localite = $location_id ? Location::find($location_id) : null;
        
        return response()->json([
            'periode' => [
                'mois' => $mois,
                'localite' => $localite,
            ],
            'statistiques_generales' => [
                'total_reservations' => $totalReservations,
                'revenus_total' => $revenus,
                'revenus_payes' => $revenusPayes,
                'total_terrains' => $totalTerrains,
                'terrains_utilises' => $terrainsUtilises,
            ],
            'reservations_par_statut' => [
                'en_attente' => $reservationsEnAttente,
                'approuvees' => $reservationsApprouvees,
                'payees' => $reservationsPayees,
                'terminees' => $reservationsTerminees,
            ],
            'top_terrains' => $topTerrains,
            'statistiques_par_localite' => $localites,
        ]);
    }
}
