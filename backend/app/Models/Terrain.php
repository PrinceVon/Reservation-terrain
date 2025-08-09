<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terrain extends Model
{
    protected $fillable = [
        'name',
        'location_id',
        'description',
        'day_price',
        'night_price',
        'is_available',
    ];

    public function images()
    {
        return $this->hasMany(\App\Models\Image::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function reservations()
    {
        return $this->hasMany(\App\Models\Reservation::class);
    }

    public function getPhotosAttribute($value)
    {
        if (!$value) return [];
        $photos = json_decode($value, true);
        return array_map(function($photo) {
            if (str_starts_with($photo, 'http')) return $photo;
            return url('storage/' . ltrim($photo, '/'));
        }, $photos);
    }
}
