<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicule;

class StatistiquesController extends Controller
{
    public function index()
    {
        return [
            'total_reservations'  => Reservation::count(),
            'reservations_en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'chiffre_affaires'    => Paiement::where('statut', 'paye')->sum('montant'),
            'vehicules_total'     => Vehicule::count(),
            'clients_total'       => User::where('role', 'client')->count(),
        ];
    }
}