<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSubscriptionController extends Controller
{
    /**
     * Afficher la liste des abonnements pour l'admin
     */
    public function index()
    {
        $admin = Auth::user();
        
        // Récupérer les abonnements des terrains de la localité de l'admin
        $subscriptions = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })
        ->with(['user', 'terrain', 'terrain.location', 'reservations'])
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json($subscriptions);
    }

    /**
     * Afficher un abonnement spécifique
     */
    public function show($id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })
        ->with(['user', 'terrain', 'terrain.location', 'reservations'])
        ->findOrFail($id);

        return response()->json($subscription);
    }

    /**
     * Approuver un abonnement
     */
    public function approve($id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })->findOrFail($id);

        if ($subscription->status !== 'en attente') {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être approuvé'
            ], 400);
        }

        // Mettre à jour le statut de l'abonnement et de toutes ses réservations
        $subscription->update(['status' => 'approuvée']);
        
        // Mettre à jour les réservations avec le même statut
        $subscription->reservations()->update(['status' => 'approuvée']);

        // Notifier le client
        $subscription->user->notify(new \App\Notifications\SubscriptionStatusChangedNotification(
            $subscription, 
            'en attente', 
            'active'
        ));

        return response()->json([
            'message' => 'Abonnement approuvé avec succès',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location')
        ]);
    }

    /**
     * Rejeter un abonnement
     */
    public function reject(Request $request, $id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })->findOrFail($id);

        if ($subscription->status !== 'en attente') {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être rejeté'
            ], 400);
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        // Mettre à jour le statut de l'abonnement et de toutes ses réservations avec le motif
        $subscription->update([
            'status' => 'rejetée',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        // Mettre à jour les réservations avec le même statut
        $subscription->reservations()->update(['status' => 'rejetée']);

        // Notifier le client avec le motif de rejet
        $subscription->user->notify(new \App\Notifications\SubscriptionStatusChangedNotification(
            $subscription, 
            'en attente', 
            'cancelled'
        ));

        return response()->json([
            'message' => 'Abonnement rejeté',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location')
        ]);
    }



    /**
     * Terminer un abonnement
     */
    public function terminate($id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })->findOrFail($id);

        if (!in_array($subscription->status, ['approuvée', 'annulée'])) {
            return response()->json([
                'message' => 'Cet abonnement ne peut pas être terminé'
            ], 400);
        }

        $oldStatus = $subscription->status;

        // Mettre à jour le statut de l'abonnement et de toutes ses réservations
        $subscription->update(['status' => 'terminée']);
        
        // Mettre à jour les réservations avec le même statut
        $subscription->reservations()->update(['status' => 'terminée']);

        // Notifier le client
        $subscription->user->notify(new \App\Notifications\SubscriptionStatusChangedNotification(
            $subscription, 
            $oldStatus, 
            'terminée'
        ));

        return response()->json([
            'message' => 'Abonnement terminé',
            'subscription' => $subscription->load('user', 'terrain', 'terrain.location')
        ]);
    }

    /**
     * Récupérer toutes les réservations d'un abonnement
     */
    public function getReservations($id)
    {
        $admin = Auth::user();
        
        $subscription = Subscription::whereHas('terrain', function($query) use ($admin) {
            $query->where('location_id', $admin->location_id);
        })->findOrFail($id);

        $reservations = $subscription->reservations()
            ->with(['terrain', 'user', 'terrain.location'])
            ->orderBy('date', 'asc')
            ->get();

        return response()->json($reservations);
    }
}
