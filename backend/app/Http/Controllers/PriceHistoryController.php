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
        
        // Calcul dynamique du prix de base avec la nouvelle logique (15min/30min)
        $terrain = $reservation->terrain;
        $start = Carbon::createFromFormat('H:i:s', $reservation->start_time);
        $end = Carbon::createFromFormat('H:i:s', $reservation->end_time);
        
        $totalMinutes = $start->diffInMinutes($end);
        $startHour = (int)$start->format('H');
        $hourlyPrice = ($startHour >= 6 && $startHour < 18) ? $terrain->day_price : $terrain->night_price;
        
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        
        $basePrice = 0;
        
        if ($hours === 0) {
            if ($minutes === 15) {
                $basePrice = $hourlyPrice / 4;
            } elseif ($minutes === 30) {
                $basePrice = $hourlyPrice / 2;
            }
        } else {
            if ($minutes === 15) {
                $basePrice = ($hours * $hourlyPrice) + ($hourlyPrice / 4);
            } elseif ($minutes === 30) {
                $basePrice = ($hours * $hourlyPrice) + ($hourlyPrice / 2);
            } else {
                $basePrice = $hours * $hourlyPrice;
            }
        }
        
        $basePrice = round($basePrice);
        
        $histories = PriceHistory::where('reservation_id', $reservationId)->orderBy('created_at')->get();
        
        return response()->json([
            'base_price' => $basePrice,
            'histories' => $histories,
        ]);
    }
} 