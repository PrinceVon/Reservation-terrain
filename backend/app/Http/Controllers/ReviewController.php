<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Reservation;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Review::with('user', 'terrain.location');
        $user = Auth::user();
        
        if ($request->has('terrain_id')) {
            $query->where('terrain_id', $request->terrain_id);
        }
        
        // Filtrage selon le rôle
        if (!$user) {
            // Visiteur : seulement les avis approuvés
            $query->where('status', 'approuvé');
        } elseif ($user->role === 'admin') {
            // Admin : seulement les avis de sa localité
            $query->whereHas('terrain', function($q) use ($user) {
                $q->where('location_id', $user->location_id);
            });
        } elseif ($user->role === 'superadmin') {
            // Superadmin : tous les avis
            // Pas de filtre supplémentaire
        } else {
            // Client : seulement les avis approuvés
            $query->where('status', 'approuvé');
        }
        
        $reviews = $query->orderByDesc('created_at')->get();
        return response()->json($reviews);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ], [
            'reservation_id.required' => 'La réservation est obligatoire.',
            'reservation_id.exists' => 'La réservation sélectionnée est invalide.',
            'rating.required' => 'La note est obligatoire.',
            'rating.min' => 'La note doit être au moins 1.',
            'rating.max' => 'La note ne peut pas dépasser 5.',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $reservation = Reservation::findOrFail($request->reservation_id);
        if (Auth::id() !== $reservation->user_id) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        if ($reservation->status !== 'terminée') {
            return response()->json(['message' => 'Vous ne pouvez évaluer qu\'après avoir utilisé le terrain.'], 409);
        }
        // Un seul avis par réservation
        if (Review::where('reservation_id', $reservation->id)->exists()) {
            return response()->json(['message' => 'Un avis a déjà été déposé pour cette réservation.'], 409);
        }
        $review = Review::create([
            'user_id' => Auth::id(),
            'terrain_id' => $reservation->terrain_id,
            'reservation_id' => $reservation->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'en attente',
        ]);

        // Notifier les admins de la localité du terrain
        $terrain = $review->terrain()->with('location')->first();
        $admins = \App\Models\User::where('role', 'admin')
            ->where('location_id', $terrain->location_id)
            ->get();
        
        foreach ($admins as $admin) {
            try {
                $admin->notify(new \App\Notifications\NewReviewNotification($review));
            } catch (\Exception $e) {
                // Optionnel : gérer l'erreur
            }
        }

        // Diffuser l'événement en temps réel (seulement pour les admins de la localité)
        try {
            event(new \App\Events\NewReviewEvent($review, 'Nouvel avis soumis pour approbation'));
        } catch (\Exception $e) {
            // Optionnel : gérer l'erreur
        }

        return response()->json($review->load('user', 'terrain'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $review = Review::with('user', 'terrain')->findOrFail($id);
        $user = Auth::user();
        if ($review->status !== 'approuvé' && (!$user || !in_array($user->role, ['admin', 'superadmin']))) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        return response()->json($review);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'superadmin'])) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approuvé,rejeté',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $review->status = $request->status;
        $review->save();
        return response()->json($review->load('user', 'terrain'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'superadmin'])) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        $review->delete();
        return response()->json(['message' => 'Avis supprimé avec succès.']);
    }
}
