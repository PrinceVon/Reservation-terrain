<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Terrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * Afficher la liste des abonnements de l'utilisateur
     */
    public function index()
    {
        $subscriptions = Subscription::where('user_id', Auth::id())
            ->with(['terrain', 'terrain.location'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($subscriptions);
    }

    /**
     * Calculer le prix mensuel d'un abonnement
     */
    public function calculatePrice(Request $request)
    {
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id',
            'selected_days' => 'required|array|min:1',
            'selected_days.*' => 'integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'start_date' => 'required|date|after_or_equal:today'
        ]);

        $terrain = Terrain::find($request->terrain_id);
        $start = Carbon::parse($request->start_date);
        $end = $start->copy()->endOfMonth();
        $today = Carbon::today();
        
        // Calculer la durée en heures (avec décimales pour les minutes)
        $startTime = Carbon::parse($request->start_time);
        $endTime = Carbon::parse($request->end_time);
        $hoursPerDay = $startTime->diffInMinutes($endTime) / 60;
        
        $pricePerHour = $this->getPricePerHour($terrain, $request->start_time);
        
        $totalOccurrences = 0;
        $breakdown = [];
        $dayNames = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        
        // Initialiser le breakdown
        foreach ($request->selected_days as $day) {
            $breakdown[$day] = [
                'name' => $dayNames[$day],
                'dates' => []
            ];
        }
        
        // Parcourir chaque jour du mois (en ne comptant que les jours futurs)
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $request->selected_days) && $date >= $today) {
                $totalOccurrences++;
                $breakdown[$date->dayOfWeek]['dates'][] = $date->format('d/m/Y');
            }
        }
        
        $monthlyPrice = $pricePerHour * $hoursPerDay * $totalOccurrences;
        
        // Déterminer si c'est jour ou nuit
        $hour = $startTime->hour;
        $timeType = ($hour >= 6 && $hour < 18) ? 'jour' : 'nuit';
        $timeTypePrice = ($hour >= 6 && $hour < 18) ? $terrain->day_price : $terrain->night_price;
        
        return response()->json([
            'total_occurrences' => $totalOccurrences,
            'monthly_price' => $monthlyPrice,
            'breakdown' => $breakdown,
            'month_name' => $start->format('F Y'),
            'hours_per_day' => round($hoursPerDay, 2),
            'price_per_hour' => $pricePerHour,
            'time_type' => $timeType,
            'time_type_price' => $timeTypePrice,
            'start_date' => $start->format('d/m/Y'),
            'end_date' => $end->format('d/m/Y')
        ]);
    }

    /**
     * Créer un nouvel abonnement
     */
    public function store(Request $request)
    {
        $request->validate([
            'terrain_id' => 'required|exists:terrains,id',
            'selected_days' => 'required|array|min:1',
            'selected_days.*' => 'integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'start_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:500'
        ]);

        // Vérifier les conflits
        $conflicts = $this->checkConflicts(
            $request->terrain_id,
            $request->selected_days,
            $request->start_time,
            $request->end_time,
            $request->start_date
        );

        if (!empty($conflicts)) {
            return response()->json([
                'message' => 'Conflits détectés avec des réservations existantes',
                'conflicts' => $conflicts
            ], 409);
        }

        // Calculer le prix
        $terrain = Terrain::find($request->terrain_id);
        $start = Carbon::parse($request->start_date);
        $end = $start->copy()->endOfMonth();
        
        $hoursPerDay = Carbon::parse($request->start_time)->diffInHours(Carbon::parse($request->end_time));
        $pricePerHour = $this->getPricePerHour($terrain, $request->start_time);
        
        $totalOccurrences = 0;
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $request->selected_days)) {
                $totalOccurrences++;
            }
        }
        
        $monthlyPrice = $pricePerHour * $hoursPerDay * $totalOccurrences;

        // Créer l'abonnement
        $subscription = Subscription::create([
            'user_id' => Auth::id(),
            'terrain_id' => $request->terrain_id,
            'selected_days' => $request->selected_days,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price_per_month' => $monthlyPrice,
            'start_date' => $request->start_date,
            'notes' => $request->notes
        ]);

        return response()->json($subscription->load('terrain', 'terrain.location'), 201);
    }

    /**
     * Afficher un abonnement spécifique
     */
    public function show($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())
            ->with(['terrain', 'terrain.location'])
            ->findOrFail($id);

        return response()->json($subscription);
    }

    /**
     * Mettre à jour un abonnement
     */
    public function update(Request $request, $id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'status' => 'sometimes|in:active,inactive,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $subscription->update($request->only(['status', 'notes']));

        return response()->json($subscription->load('terrain', 'terrain.location'));
    }

    /**
     * Supprimer un abonnement
     */
    public function destroy($id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);
        $subscription->delete();

        return response()->json(['message' => 'Abonnement supprimé avec succès']);
    }

    /**
     * Obtenir le prix par heure selon l'heure (jour/nuit)
     */
    private function getPricePerHour($terrain, $time)
    {
        $hour = Carbon::parse($time)->hour;
        
        // Jour: 06h00-18h00, Nuit: 18h00-06h00
        if ($hour >= 6 && $hour < 18) {
            return $terrain->day_price;
        } else {
            return $terrain->night_price;
        }
    }

    /**
     * Vérifier les conflits avec les réservations existantes
     */
    private function checkConflicts($terrainId, $selectedDays, $startTime, $endTime, $startDate)
    {
        $start = Carbon::parse($startDate);
        $end = $start->copy()->endOfMonth();
        
        $conflicts = [];
        
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $selectedDays)) {
                $existingReservations = \App\Models\Reservation::where('terrain_id', $terrainId)
                    ->where('date', $date->format('Y-m-d'))
                    ->where('status', '!=', 'rejetée')
                    ->where(function($query) use ($startTime, $endTime) {
                        $query->whereBetween('start_time', [$startTime, $endTime])
                              ->orWhereBetween('end_time', [$startTime, $endTime])
                              ->orWhere(function($q) use ($startTime, $endTime) {
                                  $q->where('start_time', '<=', $startTime)
                                    ->where('end_time', '>=', $endTime);
                              });
                    })
                    ->get();
                
                if ($existingReservations->count() > 0) {
                    $conflicts[] = [
                        'date' => $date->format('d/m/Y'),
                        'day_name' => $date->format('l'),
                        'reservations' => $existingReservations
                    ];
                }
            }
        }
        
        return $conflicts;
    }
}
