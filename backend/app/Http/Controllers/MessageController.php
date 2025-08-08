<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Events\NewMessageEvent;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reservation_id = $request->query('reservation_id');
        if (!$reservation_id) {
            return response()->json(['message' => 'reservation_id requis.'], 422);
        }
        $reservation = Reservation::with('terrain')->findOrFail($reservation_id);
        $user = Auth::user();
        // Contrôle d'accès : client ou admin de la localité
        if ($user->id !== $reservation->user_id &&
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $messages = Message::where('reservation_id', $reservation_id)->with('user')->orderBy('created_at')->get();
        return response()->json($messages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'content' => 'required|string',
        ], [
            'reservation_id.required' => 'La réservation est obligatoire.',
            'reservation_id.exists' => 'La réservation sélectionnée est invalide.',
            'content.required' => 'Le message ne peut pas être vide.',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $reservation = Reservation::with('terrain')->findOrFail($request->reservation_id);
        $user = Auth::user();
        // Contrôle d'accès : client ou admin de la localité
        if ($user->id !== $reservation->user_id &&
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $message = Message::create([
            'reservation_id' => $request->reservation_id,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);
        
        // Notifications selon le rôle de l'expéditeur
        if ($user->role === 'admin') {
            // Si c'est un admin qui envoie un message, notifier le client
            $reservation->user->notify(new \App\Notifications\NewMessageNotification($reservation, $message));
        } else if ($user->role === 'client') {
            // Si c'est un client qui envoie un message, notifier les admins de la localité
            $admins = User::where('role', 'admin')
                         ->where('location_id', $reservation->terrain->location_id)
                         ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NewMessageNotification($reservation, $message));
            }
        }
        
        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $reservation));
        
        return response()->json($message->load('user'), 201);
    }

    /**
     * Envoyer un message de négociation (et éventuellement une proposition de prix).
     */
    public function negotiate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'content' => 'required|string',
            'proposed_price' => 'nullable|integer|min:0',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $reservation = \App\Models\Reservation::findOrFail($request->reservation_id);
        $user = Auth::user();
        // Contrôle d'accès : client ou admin de la localité
        if ($user->id !== $reservation->user_id &&
            !($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) &&
            $user->role !== 'superadmin') {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $message = Message::create([
            'reservation_id' => $reservation->id,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);
        // Si une proposition de prix est faite, l'enregistrer dans price_histories et mettre à jour le prix
        if ($request->filled('proposed_price')) {
            // Vérifier s'il y a déjà des price_histories pour cette réservation
            $existingHistories = \App\Models\PriceHistory::where('reservation_id', $reservation->id)->count();
            
            if ($existingHistories === 0) {
                // Première proposition : old_price = prix calculé selon la nouvelle logique
                $oldPrice = $this->calculatePriceWithMinutes($reservation->start_time, $reservation->end_time, $reservation->terrain);
            } else {
                // Proposition suivante : old_price = prix actuel de la réservation
                $oldPrice = $reservation->price;
            }
            
            \App\Models\PriceHistory::create([
                'reservation_id' => $reservation->id,
                'old_price' => $oldPrice,
                'new_price' => $request->proposed_price,
            ]);
            $reservation->price = $request->proposed_price;
            $reservation->save();
        }
        // Si c'est un admin qui répond et qu'aucun admin n'est encore attribué, l'attribuer
        if ($user->role === 'admin' && $reservation->admin_id === null) {
            $reservation->admin_id = $user->id;
            $reservation->save();
        }
        
        // Notifications selon le rôle de l'expéditeur
        if ($user->role === 'admin') {
            // Si c'est un admin qui répond, notifier le client
            $reservation->user->notify(new \App\Notifications\NewMessageNotification($reservation, $message));
        } else if ($user->role === 'client') {
            // Si c'est un client qui envoie un message, notifier les admins de la localité
            $admins = User::where('role', 'admin')
                         ->where('location_id', $reservation->terrain->location_id)
                         ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NewMessageNotification($reservation, $message));
            }
        }
        
        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $reservation));
        
        return response()->json($message->load('user'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
