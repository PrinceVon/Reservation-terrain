<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    protected $fillable = [
        'reservation_id',
        'old_price',
        'new_price',
    ];
}
