<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Reservation;
use App\Models\Terrain;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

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
