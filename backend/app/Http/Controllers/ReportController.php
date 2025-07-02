<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Location;
use App\Models\Terrain;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Générer un rapport (par mois, par localité)
    public function index(Request $request)
    {
        $mois = $request->query('mois'); // format YYYY-MM
        $location_id = $request->query('location_id');
        $query = Reservation::where('status', 'terminée');
        if ($mois) {
            $query->whereMonth('date', Carbon::parse($mois.'-01')->month)
                  ->whereYear('date', Carbon::parse($mois.'-01')->year);
        }
        if ($location_id) {
            $query->whereHas('terrain', function($q) use ($location_id) {
                $q->where('location_id', $location_id);
            });
        }
        $revenus = $query->sum('price');
        $nb_reservations = $query->count();
        $terrains = Terrain::when($location_id, function($q) use ($location_id) {
            $q->where('location_id', $location_id);
        })->count();
        $localite = $location_id ? Location::find($location_id) : null;
        return response()->json([
            'mois' => $mois,
            'localite' => $localite,
            'revenus' => $revenus,
            'reservations' => $nb_reservations,
            'terrains' => $terrains,
        ]);
    }
}
