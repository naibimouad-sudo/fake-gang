<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contrat;
use Illuminate\Http\Request;

class ContratController extends Controller
{
    public function index()
    {
        return Contrat::with('reservation')->get();
    }

    public function show(Request $request, $id)
    {
        $contrat = Contrat::with('reservation.vehicule', 'reservation.user')->findOrFail($id);

        if ($request->user()->role !== 'admin' && $contrat->reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Mamnou3'], 403);
        }

        return $contrat;
    }

    // admin: mli la voiture trj3
    public function cloturer(Request $request, $id)
    {
        $contrat = Contrat::findOrFail($id);

        $data = $request->validate([
            'km_retour'   => 'required|integer|min:' . $contrat->km_depart,
            'etat_retour' => 'required|string',
        ]);

        $contrat->update($data);

        // n7ddto kilométrage dyal la voiture
        $contrat->reservation->vehicule->update(['kilometrage' => $data['km_retour']]);

        return $contrat;
    }
}