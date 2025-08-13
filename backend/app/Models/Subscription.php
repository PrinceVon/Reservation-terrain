<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'terrain_id',
        'selected_days',
        'start_time',
        'end_time',
        'price_per_month',
        'status',
        'start_date',
        'end_date',
        'notes',
        'rejection_reason',
        'admin_proposed_price',
        'admin_notes'
    ];

    protected $casts = [
        'selected_days' => 'array',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'start_date' => 'date',
        'end_date' => 'date',
        'price_per_month' => 'integer',
        'admin_proposed_price' => 'integer'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function terrain()
    {
        return $this->belongsTo(Terrain::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Statuts possibles pour les abonnements (mêmes que les réservations)
    public const STATUSES = [
        'en attente',
        'approuvée',
        'rejetée',
        'terminée',
        'en négociation',
        'payée',
        'annulée'
    ];

    /**
     * Calculer le prix mensuel basé sur les jours sélectionnés
     */
    public static function calculateMonthlyPrice($terrainId, $selectedDays, $startTime, $endTime, $startDate)
    {
        $terrain = Terrain::find($terrainId);
        if (!$terrain) return 0;

        $start = Carbon::parse($startDate);
        $end = $start->copy()->endOfMonth();
        
        $hoursPerDay = Carbon::parse($startTime)->diffInHours(Carbon::parse($endTime));
        $pricePerHour = self::getPricePerHour($terrain, $startTime);
        
        $totalOccurrences = 0;
        
        // Parcourir chaque jour du mois
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $selectedDays)) {
                $totalOccurrences++;
            }
        }
        
        return $pricePerHour * $hoursPerDay * $totalOccurrences;
    }

    /**
     * Obtenir le prix par heure selon l'heure (jour/nuit)
     */
    private static function getPricePerHour($terrain, $time)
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
     * Obtenir le breakdown détaillé des jours
     */
    public static function getDayBreakdown($selectedDays, $startDate)
    {
        $start = Carbon::parse($startDate);
        $end = $start->copy()->endOfMonth();
        
        $breakdown = [];
        $dayNames = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        
        foreach ($selectedDays as $day) {
            $breakdown[$day] = [
                'name' => $dayNames[$day],
                'dates' => []
            ];
        }
        
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $selectedDays)) {
                $breakdown[$date->dayOfWeek]['dates'][] = $date->format('d/m/Y');
            }
        }
        
        return $breakdown;
    }

    /**
     * Vérifier les conflits avec les réservations existantes
     */
    public function checkConflicts($startDate)
    {
        $start = Carbon::parse($startDate);
        $end = $start->copy()->endOfMonth();
        
        $conflicts = [];
        
        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            if (in_array($date->dayOfWeek, $this->selected_days)) {
                $existingReservations = Reservation::where('terrain_id', $this->terrain_id)
                    ->where('date', $date->format('Y-m-d'))
                    ->where('status', '!=', 'rejetée')
                    ->where(function($query) {
                        $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                              ->orWhereBetween('end_time', [$this->start_time, $this->end_time])
                              ->orWhere(function($q) {
                                  $q->where('start_time', '<=', $this->start_time)
                                    ->where('end_time', '>=', $this->end_time);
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
