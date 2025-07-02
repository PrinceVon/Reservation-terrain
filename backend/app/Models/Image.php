<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'terrain_id',
        'path',
    ];

    public function terrain()
    {
        return $this->belongsTo(Terrain::class);
    }
}
