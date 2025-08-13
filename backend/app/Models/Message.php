<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'reservation_id',
        'subscription_id',
        'user_id',
        'content',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
