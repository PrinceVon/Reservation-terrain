<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Simuler le paiement d'une réservation approuvée
    public function simulate(Request $request, $reservationId)
    {
        $validator = Validator::make($request->all(), [
            'tmoney_number' => 'required|string|min:6',
        ], [
            'tmoney_number.required' => 'Le numéro TMoney est obligatoire.',
            'tmoney_number.min' => 'Le numéro TMoney doit contenir au moins 6 chiffres.',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $reservation = Reservation::findOrFail($reservationId);
        // Seul le client concerné peut payer
        if (Auth::id() !== $reservation->user_id) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        if ($reservation->status !== 'approuvée') {
            return response()->json(['message' => 'La réservation doit être approuvée avant paiement.'], 409);
        }
        // Simuler le paiement (enregistrer le numéro fictif, marquer comme terminée)
        $reservation->status = 'terminée';
        $reservation->tmoney_number = $request->tmoney_number;
        $reservation->save();
        return response()->json(['message' => 'Paiement simulé avec succès.', 'reservation' => $reservation]);
    }

    public function payTmoney(Request $request, $reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);
        // Vérifier que la réservation appartient à l'utilisateur connecté et est approuvée
        if ($reservation->user_id !== Auth::id() || $reservation->status !== 'approuvée') {
            return response()->json(['message' => 'Paiement non autorisé.'], 403);
        }
        // Simuler le paiement : on passe le statut à 'payée'
        $reservation->status = 'payée';
        $reservation->tmoney_number = $request->tmoney_number;
        $reservation->save();
        return response()->json(['message' => 'Paiement TMoney simulé avec succès.', 'reservation' => $reservation]);
    }
}
