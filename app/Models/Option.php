<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $guarded = [];

    public function reservations() { return $this->belongsToMany(Reservation::class); }
}