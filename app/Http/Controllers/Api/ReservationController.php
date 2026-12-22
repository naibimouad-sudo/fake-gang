<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use App\Models\Option;
use App\Models\Reservation;
use App\Models\Vehicule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // admin: kolchi / client: ghir dyalo
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            return Reservation::with(['user', 'vehicule', 'options'])->get();
        }

        return Reservation::with(['vehicule', 'options'])
            ->where('user_id', $request->user()->id)
            ->get();
    }

    public function show(Request $request, $id)
    {
        $reservation = Reservation::with(['user', 'vehicule', 'options', 'paiement', 'contrat'])
            ->findOrFail($id);

        if ($request->user()->role !== 'admin' && $reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Mamnou3'], 403);
        }

        return $reservation;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'date_debut'  => 'required|date|after_or_equal:today',
            'date_fin'    => 'required|date|after:date_debut',
            'lieu_depart' => 'required|string',
            'lieu_retour' => 'required|string',
            'options'     => 'nullable|array',      // ex: [1, 3]
            'options.*'   => 'exists:options,id',
        ]);

        // 1) wach la voiture libre?
        $occupee = Reservation::where('vehicule_id', $data['vehicule_id'])
            ->where('statut', '!=', 'annulee')
            ->where('date_debut', '<=', $data['date_fin'])
            ->where('date_fin', '>=', $data['date_debut'])
            ->exists();

        if ($occupee) {
            return response()->json(['message' => 'Voiture non disponible f had les dates'], 422);
        }

        $vehicule = Vehicule::findOrFail($data['vehicule_id']);

        if ($vehicule->statut !== 'disponible') {
            return response()->json(['message' => 'Voiture en maintenance'], 422);
        }

        // 2) calcul du prix
        $jours = (int) Carbon::parse($data['date_debut'])->diffInDays(Carbon::parse($data['date_fin']));
        $prix = $vehicule->prix_jour * $jours;

        foreach ($request->options ?? [] as $optionId) {
            $prix += Option::find($optionId)->prix_jour * $jours;
        }

        // 3) enregistrer
        $reservation = Reservation::create([
            'user_id'     => $request->user()->id,
            'vehicule_id' => $data['vehicule_id'],
            'date_debut'  => $data['date_debut'],
            'date_fin'    => $data['date_fin'],
            'lieu_depart' => $data['lieu_depart'],
            'lieu_retour' => $data['lieu_retour'],
            'prix_total'  => $prix,
        ]);

        $reservation->options()->attach($request->options ?? []);

        return response()->json($reservation->load(['vehicule', 'options']), 201);
    }

    public function annuler(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($request->user()->role !== 'admin' && $reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Mamnou3'], 403);
        }

        $reservation->update(['statut' => 'annulee']);

        return $reservation;
    }

    // admin: confirmer => kitkreyya contrat automatiquement
    public function confirmer($id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->statut !== 'en_attente') {
            return response()->json(['message' => 'Had la réservation ma t9drch tconfirmiha'], 422);
        }

        $reservation->update(['statut' => 'confirmee']);

        Contrat::create([
            'reservation_id' => $reservation->id,
            'km_depart'      => $reservation->vehicule->kilometrage,
            'etat_depart'    => 'bon',
            'caution'        => 2000,
        ]);

        return $reservation->load('contrat');
    }
}