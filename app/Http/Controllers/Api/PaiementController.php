<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            return Paiement::with('reservation')->get();
        }

        return Paiement::with('reservation')
            ->whereHas('reservation', function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            })
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'mode'           => 'required|in:carte,especes',
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);

        if ($request->user()->role !== 'admin' && $reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Mamnou3'], 403);
        }

        if ($reservation->paiement) {
            return response()->json(['message' => 'Déjà payé'], 422);
        }

        $paiement = Paiement::create([
            'reservation_id' => $reservation->id,
            'montant'        => $reservation->prix_total,
            'mode'           => $data['mode'],
            'statut'         => 'paye',
            'date_paiement'  => now(),
        ]);

        return response()->json($paiement, 201);
    }
}