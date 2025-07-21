<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PriceHistory;
use Carbon\Carbon;

class PriceHistoryController extends Controller
{
    // Retourne l'historique des prix pour une réservation donnée
    public function index(Request $request)
    {
        $reservationId = $request->query('reservation_id');
        if (!$reservationId) {
            return response()->json(['message' => 'reservation_id requis.'], 422);
        }
        
        $reservation = \App\Models\Reservation::with('terrain')->find($reservationId);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation non trouvée.'], 404);
        }
        
        // Calcul dynamique du prix de base (comme dans ReservationController@store)
        $terrain = $reservation->terrain;
        $start = Carbon::createFromFormat('H:i:s', $reservation->start_time);
        $end = Carbon::createFromFormat('H:i:s', $reservation->end_time);
        $basePrice = 0;
        $current = $start->copy();
        while ($current < $end) {
            $hour = (int)$current->format('H');
            if ($hour >= 6 && $hour < 18) {
                $basePrice += $terrain->day_price;
            } else {
                $basePrice += $terrain->night_price;
            }
            $current->addHour();
        }
        
        $histories = PriceHistory::where('reservation_id', $reservationId)->orderBy('created_at')->get();
        
        return response()->json([
            'base_price' => $basePrice,
            'histories' => $histories,
        ]);
    }
} 