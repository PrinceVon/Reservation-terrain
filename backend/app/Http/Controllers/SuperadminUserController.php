<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SuperadminUserController extends Controller
{
    // Liste tous les utilisateurs, avec option de filtrer par rôle
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }
        $users = $query->get();
        return response()->json($users);
    }

    // Désactiver un utilisateur
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = false;
        $user->save();
        return response()->json(['message' => 'Utilisateur désactivé']);
    }

    // Réactiver un utilisateur
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = true;
        $user->save();
        return response()->json(['message' => 'Utilisateur réactivé']);
    }

    // Supprimer (soft delete) un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé']);
    }

    // Restaurer un utilisateur supprimé
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return response()->json(['message' => 'Utilisateur restauré']);
    }
} 