<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Lister les notifications du user connecté
    public function index()
    {
        $user = Auth::user();
        \Log::info('Récupération des notifications pour l\'utilisateur:', ['user_id' => $user->id, 'user_role' => $user->role]);
        
        $notifications = $user->notifications()->orderByDesc('created_at')->get();
        \Log::info('Notifications trouvées:', ['count' => $notifications->count()]);
        
        return response()->json($notifications);
    }

    // Supprimer une notification
    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->delete();
        return response()->json(['message' => 'Notification supprimée.']);
    }

    // Marquer une notification comme lue
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['message' => 'Notification marquée comme lue.']);
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();
        return response()->json(['message' => 'Toutes les notifications marquées comme lues.']);
    }
}
