<?php

namespace App\Http\Controllers;

use App\Models\AppReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AppReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AppReview::with('user');
        
        // Si pas admin/superadmin, ne montrer que les avis approuvés
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'superadmin'])) {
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
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'La note est obligatoire.',
            'rating.min' => 'La note doit être au moins 1.',
            'rating.max' => 'La note ne peut pas dépasser 5.',
            'comment.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Optionnel : Vérifier si l'utilisateur a déjà laissé un avis récemment (dans les 30 derniers jours)
        $recentReview = AppReview::where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subDays(30))
            ->first();
        
        if ($recentReview) {
            return response()->json(['message' => 'Vous avez déjà laissé un avis récemment. Vous pourrez en laisser un autre dans 30 jours.'], 409);
        }

        $review = AppReview::create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'en attente',
        ]);

        // Notifier les superadmins
        $superadmins = \App\Models\User::where('role', 'superadmin')->get();
        foreach ($superadmins as $superadmin) {
            try {
                $superadmin->notify(new \App\Notifications\NewAppReviewNotification($review));
            } catch (\Exception $e) {
                // Optionnel : gérer l'erreur
            }
        }

        // Diffuser l'événement en temps réel
        try {
            event(new \App\Events\NewAppReviewEvent($review, 'Nouvel avis d\'application soumis'));
        } catch (\Exception $e) {
            // Optionnel : gérer l'erreur
        }

        return response()->json($review->load('user'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $review = AppReview::with('user')->findOrFail($id);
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
        $review = AppReview::findOrFail($id);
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

        return response()->json($review->load('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $review = AppReview::findOrFail($id);
        $user = Auth::user();
        
        if (!$user || !in_array($user->role, ['admin', 'superadmin'])) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        $review->delete();
        return response()->json(['message' => 'Avis supprimé avec succès.']);
    }

    /**
     * Get statistics for app reviews
     */
    public function stats()
    {
        $averageRating = AppReview::where('status', 'approuvé')->avg('rating');
        
        $stats = [
            'total' => AppReview::where('status', 'approuvé')->count(),
            'average_rating' => $averageRating ? round($averageRating, 1) : 0,
            'rating_distribution' => [
                1 => AppReview::where('status', 'approuvé')->where('rating', 1)->count(),
                2 => AppReview::where('status', 'approuvé')->where('rating', 2)->count(),
                3 => AppReview::where('status', 'approuvé')->where('rating', 3)->count(),
                4 => AppReview::where('status', 'approuvé')->where('rating', 4)->count(),
                5 => AppReview::where('status', 'approuvé')->where('rating', 5)->count(),
            ]
        ];

        return response()->json($stats);
    }
} 