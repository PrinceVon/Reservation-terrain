<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public function terrains()
    {
        return $this->hasMany(Terrain::class);
    }
}
