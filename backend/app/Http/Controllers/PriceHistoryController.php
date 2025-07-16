<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PriceHistory;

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
        
        // Le vrai prix de base est celui du terrain, pas celui de la réservation
        $basePrice = $reservation->terrain->price;
        
        $histories = PriceHistory::where('reservation_id', $reservationId)->orderBy('created_at')->get();
        
        return response()->json([
            'base_price' => $basePrice,
            'histories' => $histories,
        ]);
    }
} 