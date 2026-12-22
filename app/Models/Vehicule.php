<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $guarded = [];

    public function categorie()    { return $this->belongsTo(Categorie::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function maintenances() { return $this->hasMany(Maintenance::class); }
    public function avis()         { return $this->hasMany(Avis::class); }
}