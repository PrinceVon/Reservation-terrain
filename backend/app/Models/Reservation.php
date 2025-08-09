<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'terrain_id',
        'admin_id',
        'subscription_id',
        'date',
        'end_date',
        'start_time',
        'end_time',
        'price',
        'status',
        'transaction_id',
        'payment_method',
        'paid_at',
        'tmoney_number',
        'rejection_reason',
    ];

    public function terrain()
    {
        return $this->belongsTo(Terrain::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // Statuts possibles pour les réservations
    public const STATUSES = [
        'en attente',
        'approuvée', 
        'rejetée',
        'terminée',
        'en négociation',
        'payée',
        'annulée'
    ];
}
