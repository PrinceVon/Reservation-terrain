<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    // Récupérer les utilisateurs avec le plus de réservations annulées
    public function usersWithCancelledReservations()
    {
        $users = User::select('users.*')
            ->selectRaw('COUNT(reservations.id) as cancelled_count')
            ->selectRaw('SUM(reservations.price) as total_cancelled_amount')
            ->leftJoin('reservations', 'users.id', '=', 'reservations.user_id')
            ->where('reservations.status', 'annulée')
            ->groupBy('users.id', 'users.name', 'users.email', 'users.role', 'users.is_active', 'users.deleted_at', 'users.created_at', 'users.updated_at')
            ->orderByDesc('cancelled_count')
            ->orderByDesc('total_cancelled_amount')
            ->limit(20)
            ->get();

        return response()->json($users);
    }

    // NOUVEAU: Statistiques détaillées d'un utilisateur pour la modale Superadmin
    public function userStats($id)
    {
        $user = User::findOrFail($id);

        $baseQuery = Reservation::where('user_id', $user->id);

        $totalReservations = (clone $baseQuery)->count();

        $byStatus = (clone $baseQuery)
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('COALESCE(SUM(price), 0) as amount'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $cancelledCount = $byStatus->get('annulée')->count ?? 0;
        $cancelledAmount = $byStatus->get('annulée')->amount ?? 0;

        // CA payé = somme des prix des réservations avec statut 'payée' OU 'terminée'
        $paidAmount = (clone $baseQuery)
            ->whereIn('status', ['payée', 'terminée'])
            ->sum('price');

        $approvedAmount = (clone $baseQuery)
            ->where('status', 'approuvée')
            ->sum('price');

        $recentReservations = (clone $baseQuery)
            ->with(['terrain:id,name', 'terrain.location:id,name'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id','terrain_id','date','start_time','end_time','status','price']);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
                'deactivation_reason' => $user->deactivation_reason,
                'deactivated_at' => $user->deactivated_at,
                'created_at' => $user->created_at,
            ],
            'totals' => [
                'reservations' => $totalReservations,
                'ca_paye' => (int) $paidAmount,
                'ca_approuve' => (int) $approvedAmount,
                'cancelled_count' => (int) $cancelledCount,
                'cancelled_amount' => (int) $cancelledAmount,
            ],
            'by_status' => $byStatus->map(function ($row) {
                return [
                    'count' => (int) $row->count,
                    'amount' => (int) $row->amount,
                ];
            }),
            'recent_reservations' => $recentReservations->map(function ($r) {
                return [
                    'id' => $r->id,
                    'date' => $r->date,
                    'start_time' => $r->start_time,
                    'end_time' => $r->end_time,
                    'status' => $r->status,
                    'price' => (int) $r->price,
                    'terrain' => $r->terrain ? [
                        'id' => $r->terrain->id,
                        'name' => $r->terrain->name,
                        'location' => $r->terrain->location ? [
                            'id' => $r->terrain->location->id,
                            'name' => $r->terrain->location->name,
                        ] : null,
                    ] : null,
                ];
            }),
        ]);
    }

    // Désactiver un utilisateur
    public function deactivate(Request $request, $id)
    {
        $request->validate([
            'deactivation_reason' => 'required|string|max:1000'
        ]);

        $user = User::findOrFail($id);
        $user->is_active = false;
        $user->deactivation_reason = $request->deactivation_reason;
        $user->deactivated_at = now();
        $user->save();

        return response()->json([
            'message' => 'Utilisateur désactivé avec succès',
            'deactivation_reason' => $user->deactivation_reason,
            'deactivated_at' => $user->deactivated_at
        ]);
    }

    // Réactiver un utilisateur
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = true;
        $user->deactivation_reason = null;
        $user->deactivated_at = null;
        $user->save();

        return response()->json([
            'message' => 'Utilisateur réactivé avec succès',
            'deactivation_reason' => null,
            'deactivated_at' => null
        ]);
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