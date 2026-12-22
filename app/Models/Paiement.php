<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $guarded = [];

    public function reservation() { return $this->belongsTo(Reservation::class); }
}