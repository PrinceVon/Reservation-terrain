<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Events\NewMessageEvent;

class SubscriptionNegotiationController extends Controller
{
    /**
     * Proposer un prix pour un abonnement (Admin)
     */
    public function proposePrice(Request $request, $id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })->findOrFail($id);

        if ($subscription->status !== 'en attente') {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être négocié'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'proposed_price' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:500',
            'message' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Mettre à jour l'abonnement avec le prix proposé et passer en négociation
        $subscription->update([
            'status' => 'en négociation',
            'admin_proposed_price' => $request->proposed_price,
            'admin_notes' => $request->notes
        ]);

        // Créer le premier message de négociation
        $message = Message::create([
            'subscription_id' => $subscription->id,
            'user_id' => $admin->id,
            'content' => $request->message
        ]);

        // Créer une notification pour le client
        $subscription->user->notify(new \App\Notifications\NewSubscriptionMessageNotification($subscription, $message));

        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $subscription));

        return response()->json([
            'message' => 'Prix proposé avec succès',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location'),
            'message_data' => $message
        ]);
    }

    /**
     * Envoyer un message de négociation
     */
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscription_id' => 'required|exists:subscriptions,id',
            'content' => 'required|string|max:1000',
            'proposed_price' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subscription = Subscription::findOrFail($request->subscription_id);
        $user = Auth::user();

        // Contrôle d'accès : client ou admin de la localité (pas de superadmin)
        if ($user->id !== $subscription->user_id &&
            !($user->role === 'admin' && $user->location_id == $subscription->terrain->location_id)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        // La négociation doit être active
        if ($subscription->status !== 'en négociation') {
            return response()->json(['message' => 'La négociation n\'est pas active pour cet abonnement.'], 400);
        }

        // Alternance: empêcher deux propositions consécutives du même utilisateur
        if ($request->filled('proposed_price')) {
            $lastMessage = Message::where('subscription_id', $subscription->id)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($lastMessage && $lastMessage->user_id === $user->id) {
                return response()->json(['message' => 'Veuillez attendre la réponse de l\'autre partie avant de proposer un nouveau prix.'], 400);
            }
        }

        // Si une proposition de prix est faite (client ou admin), mettre à jour la proposition courante
        if ($request->filled('proposed_price')) {
            $subscription->update([
                'admin_proposed_price' => $request->proposed_price,
                'status' => 'en négociation'
            ]);
        }

        $message = Message::create([
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        // Créer des notifications selon le rôle de l'expéditeur
        if ($user->role === 'admin') {
            // Admin envoie un message au client
            $subscription->user->notify(new \App\Notifications\NewSubscriptionMessageNotification($subscription, $message));
        } else {
            // Client envoie un message aux admins de la localité
            $admins = \App\Models\User::where('role', 'admin')
                ->where('location_id', $subscription->terrain->location_id)
                ->get();
            
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NewSubscriptionMessageNotification($subscription, $message));
            }
        }

        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $subscription));

        return response()->json($message->load('user'), 201);
    }

    /**
     * Accepter la négociation (Client ou Admin)
     */
    public function acceptNegotiation($id)
    {
        $subscription = Subscription::findOrFail($id);
        $user = Auth::user();

        // Accès: client propriétaire ou admin de la localité
        if ($user->id !== $subscription->user_id &&
            !($user->role === 'admin' && $user->location_id == $subscription->terrain->location_id)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        if ($subscription->status !== 'en négociation') {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être accepté',
                'current_status' => $subscription->status,
                'subscription_id' => $subscription->id
            ], 400);
        }

        // Mettre à jour le prix avec la dernière proposition acceptée
        $subscription->update([
            'status' => 'approuvée',
            'price_per_month' => $subscription->admin_proposed_price
        ]);

        // Mettre à jour les réservations avec le même statut
        $subscription->reservations()->update(['status' => 'approuvée']);

        // Créer un message de confirmation
        $message = Message::create([
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'content' => 'J\'accepte le prix proposé de ' . $subscription->admin_proposed_price . ' FCFA par mois.'
        ]);

        // Notifier la partie adverse (notif spécifique acceptation)
        if ($user->role === 'admin') {
            $subscription->user->notify(new \App\Notifications\SubscriptionAcceptedNotification($subscription));
        } else {
            $admins = \App\Models\User::where('role', 'admin')
                ->where('location_id', $subscription->terrain->location_id)
                ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\SubscriptionAcceptedNotification($subscription));
            }
        }

        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $subscription));

        return response()->json([
            'message' => 'Négociation acceptée',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location')
        ]);
    }

    /**
     * Refuser la négociation (Client ou Admin)
     */
    public function refuseNegotiation($id)
    {
        $subscription = Subscription::findOrFail($id);
        $user = Auth::user();

        // Accès: client propriétaire ou admin de la localité
        if ($user->id !== $subscription->user_id &&
            !($user->role === 'admin' && $user->location_id == $subscription->terrain->location_id)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        if ($subscription->status !== 'en négociation') {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être refusé'
            ], 400);
        }

        // Clôturer la négociation: statut rejetée et vider la proposition
        $subscription->update([
            'status' => 'rejetée',
            'admin_proposed_price' => null,
            'admin_notes' => null
        ]);

        // Créer un message de refus
        $message = Message::create([
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'content' => 'Je refuse le prix proposé. La négociation est clôturée.'
        ]);

        // Notifier la partie adverse (notif spécifique refus)
        if ($user->role === 'admin') {
            $subscription->user->notify(new \App\Notifications\SubscriptionRefusedNotification($subscription));
        } else {
            $admins = \App\Models\User::where('role', 'admin')
                ->where('location_id', $subscription->terrain->location_id)
                ->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\SubscriptionRefusedNotification($subscription));
            }
        }

        // Diffuser l'événement en temps réel
        event(new NewMessageEvent($message, $subscription));

        return response()->json([
            'message' => 'Négociation refusée',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location')
        ]);
    }

    /**
     * Récupérer les messages d'un abonnement
     */
    public function getMessages($id)
    {
        $subscription = Subscription::findOrFail($id);
        $user = Auth::user();

        // Contrôle d'accès (sans superadmin)
        if ($user->id !== $subscription->user_id &&
            !($user->role === 'admin' && $user->location_id == $subscription->terrain->location_id)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        $messages = Message::where('subscription_id', $id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }
}
