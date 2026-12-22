<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $guarded = [];

    public function user()     { return $this->belongsTo(User::class); }
    public function vehicule() { return $this->belongsTo(Vehicule::class); }
    public function paiement() { return $this->hasOne(Paiement::class); }
    public function contrat()  { return $this->hasOne(Contrat::class); }
    public function options()  { return $this->belongsToMany(Option::class); }
}