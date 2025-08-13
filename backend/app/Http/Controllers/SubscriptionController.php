<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;

class SubscriptionController extends Controller
{
    /**
     * Afficher la liste des abonnements de l'utilisateur
     */
    public function index()
    {
        $subscriptions = Subscription::where('user_id', Auth::id())
            ->with(['terrain', 'terrain.location'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($subscriptions);
    }

    /**
     * Calculer le prix mensuel d'un abonnement
     */
    public function calculatePrice(Request $request)
    {
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id',
            'selected_days' => 'required|array|min:1',
            'selected_days.*' => 'integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after_or_equal:start_time',
            'start_date' => 'required|date|after_or_equal:today'
        ]);

        $terrain = Terrain::find($request->terrain_id);
        $start = Carbon::parse($request->start_date);
        $end = $start->copy()->endOfMonth();
        $today = Carbon::today();
        
        // Calculer la durée en heures (avec décimales pour les minutes)
        $startTime = Carbon::parse($request->start_time);
        $endTime = Carbon::parse($request->end_time);
        $hoursPerDay = $startTime->diffInMinutes($endTime) / 60;
        
        $pricePerHour = $this->getPricePerHour($terrain, $request->start_time);
        
        $totalOccurrences = 0;
        $breakdown = [];
        $dayNames = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        
        // Initialiser le breakdown
        foreach ($request->selected_days as $day) {
            $breakdown[$day] = [
                'name' => $dayNames[$day],
                'dates' => []
            ];
        }
        
        // Parcourir chaque jour du mois (en ne comptant que les jours futurs)
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $request->selected_days) && $date >= $today) {
                $totalOccurrences++;
                $breakdown[$date->dayOfWeek]['dates'][] = $date->format('d/m/Y');
            }
        }
        
        $monthlyPrice = $pricePerHour * $hoursPerDay * $totalOccurrences;
        
        // Déterminer si c'est jour ou nuit
        $hour = $startTime->hour;
        $timeType = ($hour >= 6 && $hour < 18) ? 'jour' : 'nuit';
        $timeTypePrice = ($hour >= 6 && $hour < 18) ? $terrain->day_price : $terrain->night_price;
        
        return response()->json([
            'total_occurrences' => $totalOccurrences,
            'monthly_price' => $monthlyPrice,
            'breakdown' => $breakdown,
            'month_name' => $start->format('F Y'),
            'hours_per_day' => round($hoursPerDay, 2),
            'price_per_hour' => $pricePerHour,
            'time_type' => $timeType,
            'time_type_price' => $timeTypePrice,
            'start_date' => $start->format('d/m/Y'),
            'end_date' => $end->format('d/m/Y')
        ]);
    }

    /**
     * Créer un nouvel abonnement
     */
    public function store(Request $request)
    {
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id',
            'selected_days' => 'required|array|min:1',
            'selected_days.*' => 'integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after_or_equal:start_time',
            'start_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:500'
        ]);

        // Vérifier les conflits
        $conflicts = $this->checkConflicts(
            $request->terrain_id,
            $request->selected_days,
            $request->start_time,
            $request->end_time,
            $request->start_date
        );

        if (!empty($conflicts)) {
            return response()->json([
                'message' => 'Conflits détectés avec des réservations existantes',
                'conflicts' => $conflicts
            ], 409);
        }

        // Calculer le prix
        $terrain = Terrain::find($request->terrain_id);
        $start = Carbon::parse($request->start_date);
        $end = $start->copy()->endOfMonth();
        
        $hoursPerDay = Carbon::parse($request->start_time)->diffInHours(Carbon::parse($request->end_time));
        $pricePerHour = $this->getPricePerHour($terrain, $request->start_time);
        
        $totalOccurrences = 0;
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $request->selected_days)) {
                $totalOccurrences++;
            }
        }
        
        $monthlyPrice = $pricePerHour * $hoursPerDay * $totalOccurrences;

        // Créer l'abonnement avec statut "en attente"
        $subscription = Subscription::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'selected_days' => $request->selected_days,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price_per_month' => $monthlyPrice,
            'start_date' => $request->start_date,
            'status' => 'en attente', // Statut initial
            'notes' => $request->notes
        ]);

        // Créer toutes les réservations pour cet abonnement
        $this->createAllReservationsForSubscription($subscription);

        // Notifier les admins de la localité
        $this->notifyAdminsOfNewSubscription($subscription);

        return response()->json($subscription->load('terrain', 'terrain.location'), 201);
    }

    /**
     * Afficher un abonnement spécifique
     */
    public function show($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->with(['terrain', 'terrain.location'])
            ->findOrFail($id);

        return response()->json($subscription);
    }

    /**
     * Mettre à jour un abonnement
     */
    public function update(Request $request, $id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'status' => 'sometimes|in:active,inactive,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $subscription->update($request->only(['status', 'notes']));

        return response()->json($subscription->load('terrain', 'terrain.location'));
    }

    /**
     * Supprimer un abonnement
     */
    public function destroy($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);
        $subscription->delete();

        return response()->json(['message' => 'Abonnement supprimé avec succès']);
    }

    /**
     * Obtenir le prix par heure selon l'heure (jour/nuit)
     */
    private function getPricePerHour($terrain, $time)
    {
        $hour = Carbon::parse($time)->hour;
        
        // Jour: 06h00-18h00, Nuit: 18h00-06h00
        if ($hour >= 6 && $hour < 18) {
            return $terrain->day_price;
        } else {
            return $terrain->night_price;
        }
    }

    /**
     * Vérifier les conflits avec les réservations existantes
     */
    private function checkConflicts($terrainId, $selectedDays, $startTime, $endTime, $startDate)
    {
        $start = Carbon::parse($startDate);
        $end = $start->copy()->endOfMonth();

        $conflicts = [];

        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (!in_array($date->dayOfWeek, $selectedDays)) {
                continue;
            }

            // Rechercher uniquement les réservations bloquantes et qui se chevauchent strictement
            $existingReservations = \App\Models\Reservation::where('terrain_id', $terrainId)
                ->where('date', $date->format('Y-m-d'))
                ->whereIn('status', ['en attente', 'approuvée', 'payée', 'en négociation'])
                ->where(function ($q) use ($startTime, $endTime) {
                    // Chevauchement strict: (existing.start < new.end) AND (existing.end > new.start)
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                })
                ->with(['user', 'terrain'])
                ->get();

            if ($existingReservations->isEmpty()) {
                continue;
            }

            $conflictDetails = [];
            foreach ($existingReservations as $reservation) {
                $conflictType = $this->determineConflictType($startTime, $endTime, $reservation->start_time, $reservation->end_time);
                $conflictDetails[] = [
                    'reservation_id' => $reservation->id,
                    'user_name' => $reservation->user->name ?? 'Utilisateur inconnu',
                    'start_time' => $reservation->start_time,
                    'end_time' => $reservation->end_time,
                    'status' => $reservation->status,
                    'conflict_type' => $conflictType,
                    'conflict_reason' => $this->getConflictReason($conflictType, $reservation->start_time, $reservation->end_time, $startTime, $endTime),
                ];
            }

            $conflicts[] = [
                'date' => $date->format('d/m/Y'),
                'day_name' => $this->getFrenchDayName($date->dayOfWeek),
                'day_of_week' => $date->dayOfWeek,
                'conflicts' => $conflictDetails,
                'total_conflicts' => $existingReservations->count(),
            ];
        }

        return $conflicts;
    }
    
    /**
     * Déterminer le type de conflit
     */
    private function determineConflictType($newStart, $newEnd, $existingStart, $existingEnd)
    {
        $newStartTime = Carbon::parse($newStart);
        $newEndTime = Carbon::parse($newEnd);
        $existingStartTime = Carbon::parse($existingStart);
        $existingEndTime = Carbon::parse($existingEnd);
        
        // Pas de conflit si la nouvelle réservation touche mais ne chevauche pas (bords inclusifs) :
        if ($newEndTime->equalTo($existingStartTime) || $newStartTime->equalTo($existingEndTime)) {
            return 'none';
        }

        // Conflit s'il y a chevauchement strict (intervalle ouvert)
        if ($newStartTime->lt($existingEndTime) && $newEndTime->gt($existingStartTime)) {
            // Spécifier le type pour info
            if ($newStartTime->gte($existingStartTime) && $newEndTime->lte($existingEndTime)) return 'complete_overlap';
            if ($newStartTime->gte($existingStartTime) && $newStartTime->lt($existingEndTime)) return 'start_overlap';
            if ($newEndTime->gt($existingStartTime) && $newEndTime->lte($existingEndTime)) return 'end_overlap';
            if ($newStartTime->lte($existingStartTime) && $newEndTime->gte($existingEndTime)) return 'encapsulation';
        }

        return 'none';
    }
    
    /**
     * Obtenir la raison du conflit en français
     */
    private function getConflictReason($conflictType, $existingStart, $existingEnd, $newStart, $newEnd)
    {
        $existingStartTime = Carbon::parse($existingStart)->format('H:i');
        $existingEndTime = Carbon::parse($existingEnd)->format('H:i');
        $newStartTime = Carbon::parse($newStart)->format('H:i');
        $newEndTime = Carbon::parse($newEnd)->format('H:i');
        
        switch ($conflictType) {
            case 'none':
                return "Pas de conflit";
            case 'complete_overlap':
                return "Votre créneau ({$newStartTime}-{$newEndTime}) est entièrement dans une réservation existante ({$existingStartTime}-{$existingEndTime})";
            
            case 'start_overlap':
                return "Votre créneau commence ({$newStartTime}) pendant une réservation existante ({$existingStartTime}-{$existingEndTime})";
            
            case 'end_overlap':
                return "Votre créneau se termine ({$newEndTime}) pendant une réservation existante ({$existingStartTime}-{$existingEndTime})";
            
            case 'encapsulation':
                return "Votre créneau ({$newStartTime}-{$newEndTime}) englobe une réservation existante ({$existingStartTime}-{$existingEndTime})";
            
            default:
                return "Conflit d'horaire avec une réservation existante ({$existingStartTime}-{$existingEndTime})";
        }
    }
    
    /**
     * Obtenir le nom du jour en français
     */
    private function getFrenchDayName($dayOfWeek)
    {
        $days = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi'
        ];
        
        return $days[$dayOfWeek] ?? 'Jour inconnu';
    }

    /**
     * Créer toutes les réservations pour un abonnement
     */
    private function createAllReservationsForSubscription($subscription)
    {
        $startDate = Carbon::parse($subscription->start_date);
        $endDate = $startDate->copy()->endOfMonth();
        
        // Charger le terrain explicitement
        $terrain = \App\Models\Terrain::find($subscription->terrain_id);
        if (!$terrain) {
            throw new \Exception('Terrain non trouvé');
        }
        
        $startTime = Carbon::parse($subscription->start_time);
        $endTime = Carbon::parse($subscription->end_time);
        $hoursPerDay = $startTime->diffInMinutes($endTime) / 60;
        
        // Déterminer le prix selon l'heure (jour/nuit)
        $hour = $startTime->hour;
        $pricePerHour = ($hour >= 6 && $hour < 18) ? $terrain->day_price : $terrain->night_price;
        $totalPrice = $pricePerHour * $hoursPerDay;
        
        $createdReservations = [];
        
        // Parcourir chaque jour du mois
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            // Vérifier si ce jour correspond aux jours sélectionnés de l'abonnement
            if (in_array($date->dayOfWeek, $subscription->selected_days)) {
                // Créer la réservation avec le même statut que l'abonnement
                $reservation = \App\Models\Reservation::create([
                    'user_id' => $subscription->user_id,
                    'terrain_id' => $subscription->terrain_id,
                    'date' => $date->format('Y-m-d'),
                    'start_time' => $subscription->start_time,
                    'end_time' => $subscription->end_time,
                    'price' => $totalPrice,
                    'status' => $subscription->status, // Même statut que l'abonnement
                    'subscription_id' => $subscription->id, // Lier à l'abonnement
                ]);
                
                $createdReservations[] = $reservation;
            }
        }
        
        return $createdReservations;
    }

    /**
     * Notifier les admins de la localité d'un nouvel abonnement
     */
    private function notifyAdminsOfNewSubscription($subscription)
    {
        // Charger le terrain avec sa localité
        $terrain = \App\Models\Terrain::with('location')->find($subscription->terrain_id);
        if (!$terrain || !$terrain->location) {
            \Illuminate\Support\Facades\Log::warning('Impossible de notifier les admins - terrain ou localité non trouvé', [
                'subscription_id' => $subscription->id,
                'terrain_id' => $subscription->terrain_id
            ]);
            return;
        }
        
        $admins = \App\Models\User::where('role', 'admin')
            ->where('location_id', $terrain->location_id)
            ->get();
        
        foreach ($admins as $admin) {
            try {
                // Créer une notification personnalisée pour les abonnements
                $admin->notify(new \App\Notifications\NewSubscriptionNotification($subscription));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Erreur lors de la notification admin pour abonnement', [
                    'admin_id' => $admin->id,
                    'subscription_id' => $subscription->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Mettre à jour le statut d'un abonnement et de toutes ses réservations
     */
    public function updateStatus(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:en attente,approuvée,rejetée,terminée,en négociation,payée,annulée'
        ]);
        
        $oldStatus = $subscription->status;
        $newStatus = $request->status;
        
        // Mettre à jour le statut de l'abonnement
        $subscription->update(['status' => $newStatus]);
        
        // Mettre à jour le statut de toutes les réservations liées
        \App\Models\Reservation::where('subscription_id', $subscription->id)
            ->update(['status' => $newStatus]);
        
        // Notifier le client du changement de statut
        $this->notifyClientOfStatusChange($subscription, $oldStatus, $newStatus);
        
        return response()->json([
            'message' => 'Statut de l\'abonnement mis à jour avec succès',
            'subscription' => $subscription->load('terrain', 'terrain.location')
        ]);
    }

    /**
     * Paiement d'un abonnement via FedaPay (simulation comme réservation).
     * Met l'abonnement et toutes ses réservations au statut "payée".
     */
    public function payFedaPay(Request $request, $id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'transaction_id' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:payée',
            'tmoney_number' => 'nullable|string|min:6'
        ]);
        
        // Vérifier que l'abonnement est approuvé
        if ($subscription->status !== 'approuvée') {
            return response()->json(['message' => 'L\'abonnement doit être approuvé pour être payé.'], 409);
        }
        
        // Le montant reçu est déjà en FCFA (entier)
        $amountInFCFA = $request->amount;
        
        // Vérifier que le montant correspond au prix de l'abonnement (avec une tolérance de 1 FCFA)
        if (abs($amountInFCFA - $subscription->price_per_month) > 1) {
            return response()->json([
                'message' => 'Le montant ne correspond pas au prix de l\'abonnement.',
                'expected' => $subscription->price_per_month,
                'received' => $amountInFCFA
            ], 422);
        }
        
        // Mettre à jour l'abonnement et les réservations liées
        $subscription->status = 'payée';
        $subscription->save();
        
        \App\Models\Reservation::where('subscription_id', $subscription->id)
            ->update([
                'status' => 'payée',
                'tmoney_number' => $request->tmoney_number
            ]);
            
        return response()->json([
            'message' => 'Abonnement payé avec succès.',
            'subscription' => $subscription->load('terrain','terrain.location')
        ]);
    }

    /**
     * Jeton QR chiffré pour un abonnement.
     */
    public function qrToken($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);
        $payload = [
            'sid' => $subscription->id,
            'ts' => now()->timestamp,
        ];
        $token = Crypt::encryptString(json_encode($payload));
        return response()->json(['token' => $token]);
    }

    /**
     * Scan QR d'abonnement: ne marque "terminée" que la réservation du jour, et termine l'abonnement lorsque toutes ses réservations sont terminées.
     */
    public function scanQr(Request $request)
    {
        $request->validate(['token' => 'required|string']);
        
        \Log::info('Scan QR abonnement - Token reçu', ['token_length' => strlen($request->token)]);
        
        try {
            $decoded = json_decode(Crypt::decryptString($request->token), true);
            \Log::info('Scan QR abonnement - Token décodé', ['decoded' => $decoded]);
        } catch (\Exception $e) {
            \Log::error('Scan QR abonnement - Erreur de décodage', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'QR invalide.'], 422);
        }
        
        if (!$decoded || empty($decoded['sid'])) {
            \Log::warning('Scan QR abonnement - Données manquantes', ['decoded' => $decoded]);
            return response()->json(['message' => 'QR non reconnu.'], 422);
        }
        
        $subscription = Subscription::with(['terrain.location', 'user'])->find($decoded['sid']);
        if (!$subscription) {
            \Log::warning('Scan QR abonnement - Abonnement introuvable', ['sid' => $decoded['sid']]);
            return response()->json(['message' => 'Abonnement introuvable.'], 404);
        }
        
        \Log::info('Scan QR abonnement - Abonnement trouvé', [
            'subscription_id' => $subscription->id,
            'status' => $subscription->status,
            'user_id' => $subscription->user_id
        ]);
        
        $user = Auth::user();
        // Autorisations: admin local ou superadmin
        if (!($user->role === 'superadmin' || ($user->role === 'admin' && $user->location_id == $subscription->terrain->location->id))) {
            \Log::warning('Scan QR abonnement - Accès refusé', [
                'user_role' => $user->role,
                'user_location_id' => $user->location_id,
                'subscription_location_id' => $subscription->terrain->location->id
            ]);
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        
        // Si l'abonnement est déjà terminé
        if ($subscription->status === 'terminée') {
            \Log::info('Scan QR abonnement - Abonnement déjà terminé', ['subscription_id' => $subscription->id]);
            return response()->json(['message' => 'Abonnement déjà terminé'], 409);
        }
        
        // Il faut que l'abonnement soit payé pour valider les séances
        if ($subscription->status !== 'payée') {
            \Log::warning('Scan QR abonnement - Statut incorrect', [
                'subscription_id' => $subscription->id,
                'status' => $subscription->status,
                'expected' => 'payée'
            ]);
            return response()->json(['message' => 'L\'abonnement doit être payé pour valider une séance.'], 409);
        }
        
        // Marquer uniquement la réservation du jour comme terminée
        $today = Carbon::today()->format('Y-m-d');
        $reservation = \App\Models\Reservation::where('subscription_id', $subscription->id)
            ->where('date', $today)
            ->first();
            
        if (!$reservation) {
            \Log::warning('Scan QR abonnement - Aucune séance pour aujourd\'hui', [
                'subscription_id' => $subscription->id,
                'date' => $today
            ]);
            return response()->json(['message' => 'Aucune séance pour aujourd\'hui.'], 404);
        }
        
        \Log::info('Scan QR abonnement - Réservation trouvée', [
            'reservation_id' => $reservation->id,
            'status' => $reservation->status,
            'date' => $reservation->date
        ]);
        
        if ($reservation->status === 'terminée') {
            // Vérifier si toutes les autres sont terminées
            $remaining = \App\Models\Reservation::where('subscription_id', $subscription->id)
                ->where('status', '!=', 'terminée')
                ->count();
            if ($remaining === 0) {
                $subscription->status = 'terminée';
                $subscription->save();
                \Log::info('Scan QR abonnement - Abonnement terminé', ['subscription_id' => $subscription->id]);
                return response()->json(['message' => 'Abonnement terminé', 'subscription' => $subscription]);
            }
            \Log::info('Scan QR abonnement - Séance du jour déjà terminée', ['reservation_id' => $reservation->id]);
            return response()->json(['message' => 'Séance du jour déjà terminée'], 409);
        }
        
        if (!in_array($reservation->status, ['payée', 'approuvée'])) {
            \Log::warning('Scan QR abonnement - Statut de réservation incorrect', [
                'reservation_id' => $reservation->id,
                'status' => $reservation->status
            ]);
            return response()->json(['message' => 'La séance doit être approuvée ou payée.'], 409);
        }
        
        $reservation->status = 'terminée';
        $reservation->save();
        
        \Log::info('Scan QR abonnement - Réservation marquée comme terminée', [
            'reservation_id' => $reservation->id,
            'subscription_id' => $subscription->id
        ]);
        
        // Si toutes les réservations de l'abonnement sont terminées, clore l'abonnement
        $remaining = \App\Models\Reservation::where('subscription_id', $subscription->id)
            ->where('status', '!=', 'terminée')
            ->count();
        if ($remaining === 0) {
            $subscription->status = 'terminée';
            $subscription->save();
            \Log::info('Scan QR abonnement - Abonnement terminé après validation', ['subscription_id' => $subscription->id]);
            return response()->json(['message' => 'Séance validée, abonnement terminé', 'subscription' => $subscription]);
        }
        
        \Log::info('Scan QR abonnement - Séance validée', [
            'reservation_id' => $reservation->id,
            'remaining_sessions' => $remaining
        ]);
        
        return response()->json(['message' => 'Séance du jour validée', 'reservation' => $reservation]);
    }

    /**
     * Notifier le client du changement de statut
     */
    private function notifyClientOfStatusChange($subscription, $oldStatus, $newStatus)
    {
        try {
            $subscription->user->notify(new \App\Notifications\SubscriptionStatusChangedNotification($subscription, $oldStatus, $newStatus));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Erreur lors de la notification client pour changement de statut', [
                'user_id' => $subscription->user_id,
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
