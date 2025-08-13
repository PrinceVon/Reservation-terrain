<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Canal pour les admins d'une localité spécifique
Broadcast::channel('admin.{locationId}', function ($user, $locationId) {
    return $user->role === 'admin' && $user->location_id == $locationId;
});

// Canal pour les messages de négociation d'une réservation
Broadcast::channel('reservation.{reservationId}', function ($user, $reservationId) {
    $reservation = \App\Models\Reservation::find($reservationId);
    if (!$reservation) {
        return false;
    }
    
    // Le client peut écouter ses propres réservations
    if ($user->id === $reservation->user_id) {
        return true;
    }
    
    // Les admins de la localité peuvent écouter
    if ($user->role === 'admin' && $user->location_id == $reservation->terrain->location_id) {
        return true;
    }
    
    // Les superadmins peuvent écouter
    if ($user->role === 'superadmin') {
        return true;
    }
    
    return false;
});

// Canal pour les messages de négociation d'un abonnement
Broadcast::channel('subscription.{subscriptionId}', function ($user, $subscriptionId) {
    $subscription = \App\Models\Subscription::find($subscriptionId);
    if (!$subscription) {
        return false;
    }
    
    // Le client peut écouter ses propres abonnements
    if ($user->id === $subscription->user_id) {
        return true;
    }
    
    // Les admins de la localité peuvent écouter
    if ($user->role === 'admin' && $user->location_id == $subscription->terrain->location_id) {
        return true;
    }
    // Superadmin n'intervient pas dans la négociation d'abonnement
    return false;
});

// Canal général pour les abonnements (pour les notifications)
Broadcast::channel('subscriptions', function ($user) {
    // Tous les utilisateurs authentifiés peuvent écouter ce canal
    return true;
}); 