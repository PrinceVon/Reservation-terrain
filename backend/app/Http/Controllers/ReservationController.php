<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Reservation::with('terrain');
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->has('terrain_id')) {
            $query->where('terrain_id', $request->terrain_id);
        }
        $reservations = $query->get();
        return response()->json($reservations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'terrain_id' => 'required|exists:terrains,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'terrain_id.required' => 'Le terrain est obligatoire.',
            'terrain_id.exists' => 'Le terrain sélectionné est invalide.',
            'date.required' => 'La date est obligatoire.',
            'date.after_or_equal' => 'La date doit être aujourd\'hui ou ultérieure.',
            'start_time.required' => "L'heure de début est obligatoire.",
            'end_time.required' => "L'heure de fin est obligatoire.",
            'end_time.after' => "L'heure de fin doit être après l'heure de début.",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Vérifier la disponibilité du créneau
        $exists = Reservation::where('terrain_id', $request->terrain_id)
            ->where('date', $request->date)
            ->where(function($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                  ->orWhere(function($q2) use ($request) {
                      $q2->where('start_time', '<=', $request->start_time)
                         ->where('end_time', '>=', $request->end_time);
                  });
            })
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Ce créneau est déjà réservé.'], 409);
        }

        // Calcul du tarif selon l'heure (jour/nuit)
        $terrain = Terrain::findOrFail($request->terrain_id);
        $start = Carbon::createFromFormat('H:i', $request->start_time);
        $end = Carbon::createFromFormat('H:i', $request->end_time);
        $total = 0;
        $current = $start->copy();
        while ($current < $end) {
            $hour = (int)$current->format('H');
            if ($hour >= 6 && $hour < 18) {
                $total += $terrain->day_price;
            } else {
                $total += $terrain->night_price;
            }
            $current->addHour();
        }

        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $total,
            'status' => 'en attente',
        ]);

        return response()->json($reservation->load('terrain'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $reservation = Reservation::with('terrain')->findOrFail($id);
        return response()->json($reservation);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:en attente,approuvée,rejetée,terminée',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $reservation->status = $request->status;
        $reservation->save();
        return response()->json($reservation->load('terrain'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return response()->json(['message' => 'Réservation supprimée avec succès.']);
    }
}
