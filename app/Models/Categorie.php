<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $guarded = [];

    public function vehicules() { return $this->hasMany(Vehicule::class); }
}