<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Notifications\NewReservationNotification;
use App\Notifications\ReservationAlreadyApprovedNotification;
use App\Models\User;
use App\Events\NewReservationEvent;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['terrain', 'user']);
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->has('terrain_id')) {
            $query->where('terrain_id', $request->terrain_id);
        }
        if ($request->has('subscription_id')) {
            $query->where('subscription_id', $request->subscription_id);
        }
        $reservations = $query->get();
        
        // Ajouter l'information sur les avis existants pour cette réservation
        foreach ($reservations as $reservation) {
            $reservation->has_review = \App\Models\Review::where('reservation_id', $reservation->id)->exists();
        }
        
        return response()->json($reservations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'terrain_id' => 'required|exists:terrains,id',
            'date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
        ], [
            'terrain_id.required' => 'Le terrain est obligatoire.',
            'terrain_id.exists' => 'Le terrain sélectionné est invalide.',
            'date.required' => 'La date est obligatoire.',
            'date.after_or_equal' => 'La date doit être aujourd\'hui ou ultérieure.',
            'end_date.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
            'start_time.required' => "L'heure de début est obligatoire.",
            'end_time.required' => "L'heure de fin est obligatoire.",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validation spéciale pour les réservations multi-jours
        $startTime = Carbon::createFromFormat('H:i', $request->start_time);
        $endTime = Carbon::createFromFormat('H:i', $request->end_time);
        
        // Si pas de end_date spécifiée, utiliser la même date
        $endDate = $request->end_date ?? $request->date;
        
        // Si la réservation passe minuit (end_time < start_time), end_date doit être différente
        if ($endTime->lt($startTime) && $endDate === $request->date) {
            return response()->json(['errors' => ['end_date' => ['Pour une réservation passant minuit, veuillez spécifier une date de fin différente.']]], 422);
        }

        // Vérifier la disponibilité du créneau (gestion multi-jours)
        $query = Reservation::where('terrain_id', $request->terrain_id)
            ->whereIn('status', ['en attente', 'approuvée', 'payée', 'en négociation']);
            
        // Vérifier les conflits sur la date de début
        $dateStartQuery = $query->clone()->where('date', $request->date);
        
        // Si la réservation traverse minuit, logique spéciale
        if ($endTime->lt($startTime)) {
            // Pour les réservations traversant minuit sur la date de début :
            // Vérifier toutes les réservations qui se chevauchent avec 23:00-00:00
            $dateStartQuery = $dateStartQuery->where(function($q) use ($request) {
                // Réservations qui se terminent après 23:00
                $q->where('end_time', '>', $request->start_time);
            });
        } else {
            // Logique normale pour les réservations ne traversant pas minuit
            $dateStartQuery = $dateStartQuery->where(function($q) use ($request) {
                $q->where(function($q2) use ($request) {
                    // La nouvelle réservation commence pendant qu'une autre est en cours
                    $q2->where('start_time', '<', $request->start_time)
                       ->where('end_time', '>', $request->start_time);
                })->orWhere(function($q2) use ($request) {
                    // La nouvelle réservation se termine pendant qu'une autre est en cours
                    $q2->where('start_time', '<', $request->end_time)
                       ->where('end_time', '>', $request->end_time);
                })->orWhere(function($q2) use ($request) {
                    // La nouvelle réservation englobe complètement une réservation existante
                    $q2->where('start_time', '<', $request->start_time)
                       ->where('end_time', '>', $request->end_time);
                });
            });
        }
        
        // Si c'est une réservation multi-jours, vérifier aussi la date de fin
        $dateEndQuery = null;
        if ($endDate !== $request->date) {
            $dateEndQuery = $query->clone()->where('terrain_id', $request->terrain_id)
                ->whereIn('status', ['en attente', 'approuvée', 'payée', 'en négociation'])
                ->where('date', $endDate);
                
            // Si la réservation traverse minuit, logique spéciale pour la date de fin
            if ($endTime->lt($startTime)) {
                // Pour les réservations traversant minuit sur la date de fin :
                // Vérifier toutes les réservations qui se chevauchent avec 00:00-01:00
                $dateEndQuery = $dateEndQuery->where(function($q) use ($request) {
                    // Réservations qui commencent avant 01:00
                    $q->where('start_time', '<', $request->end_time);
                });
            } else {
                // Logique normale
                $dateEndQuery = $dateEndQuery->where(function($q) use ($request) {
                    $q->where(function($q2) use ($request) {
                        $q2->where('start_time', '<', $request->start_time)
                           ->where('end_time', '>', $request->start_time);
                    })->orWhere(function($q2) use ($request) {
                        $q2->where('start_time', '<', $request->end_time)
                           ->where('end_time', '>', $request->end_time);
                    })->orWhere(function($q2) use ($request) {
                        $q2->where('start_time', '<', $request->start_time)
                           ->where('end_time', '>', $request->end_time);
                    });
                });
            }
        }
        
        // Combiner toutes les requêtes
        $conflictingReservations = $dateStartQuery;
        if ($dateEndQuery) {
            $conflictingReservations = $conflictingReservations->union($dateEndQuery);
        }
        
        $conflictingReservations = $conflictingReservations->get();
        
        // LOGS DÉTAILLÉS POUR DÉBOGUER
        Log::info('=== DÉBOGUAGE CONFLIT RÉSERVATION ===');
        Log::info('Nouvelle réservation demandée:', [
            'terrain_id' => $request->terrain_id,
            'date' => $request->date,
            'end_date' => $endDate,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'traverse_minuit' => $endTime->lt($startTime)
        ]);
        
        Log::info('Réservations existantes trouvées:', $conflictingReservations->map(function($res) {
            return [
                'id' => $res->id,
                'date' => $res->date,
                'start_time' => $res->start_time,
                'end_time' => $res->end_time,
                'status' => $res->status,
                'user_id' => $res->user_id
            ];
        })->toArray());
        
        Log::info('Nombre de conflits détectés:', ['count' => $conflictingReservations->count()]);
        
        $exists = $conflictingReservations->isNotEmpty();
        if ($exists) {
            Log::info('CONFLIT DÉTECTÉ - Réservation refusée');
            return response()->json(['message' => 'Ce créneau est déjà réservé.'], 409);
        }
        
        Log::info('AUCUN CONFLIT - Réservation autorisée');
        Log::info('=== FIN DÉBOGUAGE ===');

        // Calcul du tarif selon l'heure (jour/nuit) - Gestion multi-jours
        $terrain = Terrain::findOrFail($request->terrain_id);
        $start = Carbon::createFromFormat('H:i', $request->start_time);
        $end = Carbon::createFromFormat('H:i', $request->end_time);
        $total = 0;
        
        // Si c'est une réservation multi-jours
        if ($endDate !== $request->date) {
            // Calculer pour chaque jour
            $currentDate = Carbon::createFromFormat('Y-m-d', $request->date);
            $endDateCarbon = Carbon::createFromFormat('Y-m-d', $endDate);
            
            while ($currentDate->lte($endDateCarbon)) {
                $current = $start->copy();
                $endTime = $end->copy();
                
                // Si c'est le premier jour, commencer à start_time
                if ($currentDate->eq(Carbon::createFromFormat('Y-m-d', $request->date))) {
                    $current = $start->copy();
                } else {
                    $current = Carbon::createFromFormat('H:i', '00:00');
                }
                
                // Si c'est le dernier jour, finir à end_time
                if ($currentDate->eq($endDateCarbon)) {
                    $endTime = $end->copy();
                } else {
                    $endTime = Carbon::createFromFormat('H:i', '23:59');
                }
                
                while ($current < $endTime) {
                    $hour = (int)$current->format('H');
                    if ($hour >= 6 && $hour < 18) {
                        $total += $terrain->day_price;
                    } else {
                        $total += $terrain->night_price;
                    }
                    $current->addHour();
                }
                
                $currentDate->addDay();
            }
        } else {
            // Réservation sur une seule journée
            $current = $start->copy();
            while ($current < $end) {
                $hour = (int)$current->format('H');
                if ($hour >= 6 && $hour < 18) {
                    $total += $terrain->day_price;
                } else {
                    $total += $terrain->night_price;
                }
                $current->addHour();
            }
        }

        // Calculer le prix avec la même logique que le frontend
        $calculatedPrice = $this->calculatePriceWithMinutes($request->start_time, $request->end_time, $terrain);
        
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'date' => $request->date,
            'end_date' => $endDate,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $calculatedPrice,
            'status' => 'en attente',
        ]);

        // Notifier tous les admins de la localité du terrain
        $terrain = $reservation->terrain()->with('location')->first();
        $admins = User::where('role', 'admin')->where('location_id', $terrain->location_id)->get();
        foreach ($admins as $admin) {
            try {
                $admin->notify(new NewReservationNotification($reservation));
            } catch (\Exception $e) {
                // Optionnel : gérer l'erreur
            }
        }

        // Diffuser l'événement en temps réel
        try {
            event(new NewReservationEvent($reservation, 'Nouvelle réservation en attente d\'approbation'));
        } catch (\Exception $e) {
            // Optionnel : gérer l'erreur
        }

        return response()->json($reservation->load('terrain'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $reservation = Reservation::with(['terrain.location','user'])->findOrFail($id);
        return response()->json($reservation);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        
        // Vérifier les autorisations
        if ($user->id !== $reservation->user_id && $user->role !== 'admin' && $user->role !== 'superadmin') {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à modifier cette réservation.'], 403);
        }
        
        // Si c'est un client, vérifier que la réservation est en attente
        if ($user->role === 'client' && $reservation->status !== 'en attente') {
            return response()->json(['message' => 'Vous ne pouvez modifier que les réservations en attente.'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'date' => 'sometimes|required|date|after_or_equal:today',
            'start_time' => 'sometimes|required|date_format:H:i',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'price' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|required|in:en attente,approuvée,rejetée,terminée,annulée',
        ], [
            'date.after_or_equal' => 'La date doit être aujourd\'hui ou dans le futur.',
            'end_time.after' => 'L\'heure de fin doit être après l\'heure de début.',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        // Mettre à jour les champs fournis
        if ($request->has('date')) {
            $reservation->date = $request->date;
        }
        if ($request->has('start_time')) {
            $reservation->start_time = $request->start_time;
        }
        if ($request->has('end_time')) {
            $reservation->end_time = $request->end_time;
        }
        if ($request->has('price')) {
            $reservation->price = $request->price;
        }
        if ($request->has('status')) {
            $reservation->status = $request->status;
        }
        
        $reservation->save();
        return response()->json($reservation->load(['terrain.location', 'user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        
        // Vérifier les autorisations
        if ($user->id !== $reservation->user_id && $user->role !== 'admin' && $user->role !== 'superadmin') {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à supprimer cette réservation.'], 403);
        }
        
        // Si c'est un client, vérifier que la réservation est en attente
        if ($user->role === 'client' && $reservation->status !== 'en attente') {
            return response()->json(['message' => 'Vous ne pouvez annuler que les réservations en attente.'], 403);
        }
        
        // Si c'est un admin, vérifier qu'il est de la même localité
        if ($user->role === 'admin' && $user->location_id !== $reservation->terrain->location_id) {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à supprimer cette réservation.'], 403);
        }
        
        $reservation->delete();
        return response()->json(['message' => 'Réservation supprimée avec succès.']);
    }

    /**
     * Approve a reservation by an admin.
     */
    public function approve(Request $request, $id)
    {
        $reservation = Reservation::with('terrain')->findOrFail($id);
        // Vérifier que la réservation est encore en attente
        if ($reservation->status !== 'en attente') {
            // Notifier l'admin qui tente d'approuver que c'est déjà fait
            $admin = Auth::user();
            $terrain = $reservation->terrain()->with('location')->first();
            $admins = User::where('role', 'admin')->where('location_id', $terrain->location_id)->get();
            foreach ($admins as $otherAdmin) {
                if ($otherAdmin->id !== $reservation->admin_id) {
                    $otherAdmin->notify(new ReservationAlreadyApprovedNotification($reservation, $reservation->admin ? $reservation->admin->name : 'un autre admin'));
                }
            }
            return response()->json(['message' => 'Cette réservation a déjà été traitée.'], 409);
        }
        $admin = Auth::user();
        // Vérifier que l'utilisateur est bien admin et de la même localité que le terrain
        if ($admin->role !== 'admin' || $admin->location_id !== $reservation->terrain->location->id) {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à approuver cette réservation.'], 403);
        }
        $reservation->status = 'approuvée';
        $reservation->admin_id = $admin->id;
        $reservation->save();
        
        // Notifier le client que sa réservation a été approuvée
        $reservation->user->notify(new \App\Notifications\ReservationApprovedNotification($reservation));
        
        // Notifier les autres admins que la réservation a été approuvée
        $terrain = $reservation->terrain()->with('location')->first();
        $admins = User::where('role', 'admin')->where('location_id', $terrain->location_id)->get();
        foreach ($admins as $otherAdmin) {
            if ($otherAdmin->id !== $admin->id) {
                $otherAdmin->notify(new ReservationAlreadyApprovedNotification($reservation, $admin->name));
            }
        }
        return response()->json($reservation->load('terrain'));
    }

    /**
     * Reject a reservation by an admin.
     */
    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500'
        ], [
            'rejection_reason.required' => 'Le motif de rejet est obligatoire.',
            'rejection_reason.max' => 'Le motif de rejet ne peut pas dépasser 500 caractères.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reservation = Reservation::with('terrain')->findOrFail($id);
        // Vérifier que la réservation est encore en attente
        if ($reservation->status !== 'en attente') {
            return response()->json(['message' => 'Cette réservation a déjà été traitée.'], 409);
        }
        $admin = Auth::user();
        // Vérifier que l'utilisateur est bien admin et de la même localité que le terrain
        if ($admin->role !== 'admin' || $admin->location_id !== $reservation->terrain->location->id) {
            return response()->json(['message' => 'Vous n\'êtes pas autorisé à rejeter cette réservation.'], 403);
        }
        
        $reservation->status = 'rejetée';
        $reservation->admin_id = $admin->id;
        $reservation->rejection_reason = $request->rejection_reason;
        $reservation->save();
        
        // Notifier le client que sa réservation a été rejetée
        $reservation->user->notify(new \App\Notifications\ReservationRejectedNotification($reservation));
        
        return response()->json($reservation->load('terrain'));
    }

    /**
     * Initier une négociation de réservation.
     */
    public function startNegotiation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'terrain_id' => 'required|exists:terrains,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'proposed_price' => 'required|integer|min:0',
            'message' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Supprimer toute réservation en attente existante pour le même créneau et le même utilisateur
        Reservation::where('user_id', Auth::id())
            ->where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->where('start_time', $request->start_time)
            ->where('end_time', $request->end_time)
            ->where('status', 'en attente')
            ->delete();

        // Créer la réservation en négociation
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $request->proposed_price,
            'status' => 'en négociation',
        ]);

        // Enregistrer le premier message de négociation
        \App\Models\Message::create([
            'reservation_id' => $reservation->id,
            'user_id' => Auth::id(),
            'content' => $request->message,
        ]);

        // Historique du prix
        \App\Models\PriceHistory::create([
            'reservation_id' => $reservation->id,
            'old_price' => $this->calculatePriceWithMinutes($request->start_time, $request->end_time, $reservation->terrain), // Prix calculé selon la nouvelle logique
            'new_price' => $request->proposed_price,
        ]);

        // Notifier tous les admins de la localité du terrain
        $terrain = $reservation->terrain()->with('location')->first();
        $admins = \App\Models\User::where('role', 'admin')->where('location_id', $terrain->location_id)->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\NewNegotiationRequestNotification($reservation));
        }

        return response()->json($reservation->load('terrain'), 201);
    }

    /**
     * Accepter une négociation (client ou admin).
     */
    public function acceptNegotiation(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        // Seul le client ou l'admin de la localité peut accepter
        if ($user->id !== $reservation->user_id &&
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $reservation->status = 'approuvée';
        $reservation->save();
        
        // Notifier l'autre partie selon le rôle de l'accepteur
        if ($user->role === 'admin') {
            // Si c'est un admin qui accepte, notifier le client
            $reservation->user->notify(new \App\Notifications\NegotiationAcceptedNotification($reservation, $user));
        } else if ($user->role === 'client') {
            // Si c'est un client qui accepte, notifier les admins de la localité
            $admins = \App\Models\User::where('role', 'admin')
                                     ->where('location_id', $reservation->terrain->location_id)
                                     ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NegotiationAcceptedNotification($reservation, $user));
            }
        }
        
        return response()->json($reservation->load('terrain'));
    }

    /**
     * Refuser une négociation (client ou admin).
     */
    public function refuseNegotiation(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        // Seul le client ou l'admin de la localité peut refuser
        if ($user->id !== $reservation->user_id &&
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $reservation->status = 'rejetée';
        $reservation->save();
        
        // Notifier l'autre partie selon le rôle du refuseur
        if ($user->role === 'admin') {
            // Si c'est un admin qui refuse, notifier le client
            $reservation->user->notify(new \App\Notifications\NegotiationRefusedNotification($reservation, $user));
        } else if ($user->role === 'client') {
            // Si c'est un client qui refuse, notifier les admins de la localité
            $admins = \App\Models\User::where('role', 'admin')
                                     ->where('location_id', $reservation->terrain->location_id)
                                     ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NegotiationRefusedNotification($reservation, $user));
            }
        }
        
        return response()->json($reservation->load('terrain'));
    }

    /**
     * Marquer une réservation comme terminée (après scan QR).
     */
    public function markCompleted(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        // Vérifier que l'utilisateur est admin de la localité ou superadmin
        if (
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin'
        ) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        // Gérer les cas de statut
        if ($reservation->status === 'terminée') {
            return response()->json(['message' => 'Réservation déjà terminée'], 409);
        }
        if (!in_array($reservation->status, ['payée', 'approuvée'])) {
            return response()->json(['message' => 'La réservation doit être "payée" ou "approuvée" pour être marquée comme terminée.'], 409);
        }
        $reservation->status = 'terminée';
        $reservation->save();
        
        // Notifier le client que sa réservation a été terminée
        try {
            $reservation->user->notify(new \App\Notifications\ReservationCompletedNotification($reservation));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Erreur lors de la notification client pour réservation terminée', [
                'user_id' => $reservation->user_id,
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage()
            ]);
        }
        
        return response()->json($reservation->load(['terrain.location','user']));
    }

    /**
     * Générer un jeton QR chiffré pour une réservation (utilisé pour reçu/code QR).
     */
    public function qrToken(Request $request, $id)
    {
        $reservation = Reservation::with(['terrain.location','user'])->findOrFail($id);
        $user = Auth::user();
        // Seul le propriétaire, un admin de la localité ou un superadmin peut demander le jeton
        if ($user->id !== $reservation->user_id && !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) && $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        // Payload minimal + nonce
        $payload = [
            'rid' => $reservation->id,
            'ts' => now()->timestamp,
            'n' => Str::random(8),
        ];
        $token = Crypt::encryptString(json_encode($payload));
        return response()->json(['token' => $token]);
    }

    /**
     * Scanner/valider un QR: déchiffrer le jeton, marquer la réservation terminée si autorisé, retourner détails.
     */
    public function scanQr(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);
        $user = Auth::user();
        try {
            $decoded = json_decode(Crypt::decryptString($request->token), true);
        } catch (\Exception $e) {
            return response()->json(['message' => 'QR invalide.'], 422);
        }
        if (!$decoded || empty($decoded['rid'])) {
            return response()->json(['message' => 'QR non reconnu.'], 422);
        }
        $reservation = Reservation::with(['terrain.location','user'])->find($decoded['rid']);
        if (!$reservation) {
            return response()->json(['message' => 'Réservation introuvable.'], 404);
        }
        // Si scanné par autre moyen (pas notre app), ils ne peuvent pas déchiffrer => verront une chaîne chiffrée illisible
        // Ici, on est dans notre app: vérifier autorisations admin/superadmin
        if (!($user->role === 'superadmin' || ($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id))) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        // Valider si approuvée/payée et gérer déjà terminée
        if ($reservation->status === 'terminée') {
            return response()->json(['message' => 'Réservation déjà terminée'], 409);
        }
        if (!in_array($reservation->status, ['payée', 'approuvée'])) {
            return response()->json(['message' => 'La réservation doit être approuvée ou payée.'], 409);
        }
        $reservation->status = 'terminée';
        $reservation->save();
        
        // Notifier le client que sa réservation a été terminée
        try {
            $reservation->user->notify(new \App\Notifications\ReservationCompletedNotification($reservation));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Erreur lors de la notification client pour réservation terminée', [
                'user_id' => $reservation->user_id,
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage()
            ]);
        }
        
        return response()->json([
            'message' => 'Réservation validée et terminée.',
            'reservation' => $reservation->load(['terrain.location','user'])
        ]);
    }

    /**
     * Traiter le paiement FedaPay.
     */
    public function payFedaPay(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est le propriétaire de la réservation
        if ($user->id !== $reservation->user_id) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        
        // Vérifier que la réservation est approuvée
        if ($reservation->status !== 'approuvée') {
            return response()->json(['message' => 'La réservation doit être approuvée pour être payée.'], 409);
        }
        
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:payée',
            'tmoney_number' => 'nullable|string|min:6' // Ajouter la validation pour tmoney_number
        ], [
            'transaction_id.required' => 'L\'ID de transaction est obligatoire.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant doit être positif.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être "payée".',
            'tmoney_number.min' => 'Le numéro TMoney doit contenir au moins 6 chiffres.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        // Vérifier que le montant correspond au prix de la réservation
        $amountInFCFA = $request->amount;
        
        if (abs($amountInFCFA - $reservation->price) > 1) {
            return response()->json([
                'message' => 'Le montant ne correspond pas au prix de la réservation.',
                'expected' => $reservation->price,
                'received' => $amountInFCFA
            ], 422);
        }
        
        try {
            // Mettre à jour la réservation
            $reservation->status = 'payée';
            $reservation->transaction_id = $request->transaction_id;
            $reservation->payment_method = 'fedapay';
            $reservation->paid_at = now();
            
            // Enregistrer le numéro TMoney s'il est fourni
            if ($request->has('tmoney_number') && $request->tmoney_number) {
                $reservation->tmoney_number = $request->tmoney_number;
            }
            
            $reservation->save();
            
            // Notifier les admins de la localité
            $terrain = $reservation->terrain()->with('location')->first();
            $admins = \App\Models\User::where('role', 'admin')
                                     ->where('location_id', $terrain->location_id)
                                     ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\ReservationPaidNotification($reservation));
            }
            
            return response()->json([
                'message' => 'Paiement traité avec succès.',
                'reservation' => $reservation->load('terrain')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur paiement FedaPay: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur lors du traitement du paiement.'], 500);
        }
    }

    /**
     * Calculer le prix avec prise en compte des minutes (15min, 30min)
     */
    private function calculatePriceWithMinutes($startTime, $endTime, $terrain)
    {
        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);
        
        // Calculer la durée totale en minutes
        $totalMinutes = $start->diffInMinutes($end);
        
        // Déterminer le prix horaire selon l'heure de début
        $startHour = (int)$start->format('H');
        $hourlyPrice = ($startHour >= 6 && $startHour < 18) ? $terrain->day_price : $terrain->night_price;
        
        // Calculer les heures et minutes
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        
        $finalPrice = 0;
        
        // Si moins d'une heure, calculer proportionnellement
        if ($hours === 0) {
            if ($minutes === 15) {
                $finalPrice = $hourlyPrice / 4; // 15min = 1/4 du prix horaire
            } elseif ($minutes === 30) {
                $finalPrice = $hourlyPrice / 2; // 30min = 1/2 du prix horaire
            }
        } else {
            // Pour les heures complètes + minutes
            if ($minutes === 15) {
                $finalPrice = ($hours * $hourlyPrice) + ($hourlyPrice / 4); // heures + 1/4 d'heure
            } elseif ($minutes === 30) {
                $finalPrice = ($hours * $hourlyPrice) + ($hourlyPrice / 2); // heures + 1/2 d'heure
            } else {
                // Heures complètes uniquement
                $finalPrice = $hours * $hourlyPrice;
            }
        }
        
        return round($finalPrice);
    }
}
