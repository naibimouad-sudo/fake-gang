<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicule::with('categorie');

        // filtres (optionnels)
        if ($request->categorie_id) $query->where('categorie_id', $request->categorie_id);
        if ($request->carburant)    $query->where('carburant', $request->carburant);
        if ($request->boite)        $query->where('boite', $request->boite);

        // ghir les voitures libres bin 2 dates
        if ($request->date_debut && $request->date_fin) {
            $query->where('statut', 'disponible')
                ->whereDoesntHave('reservations', function ($q) use ($request) {
                    $q->where('statut', '!=', 'annulee')
                      ->where('date_debut', '<=', $request->date_fin)
                      ->where('date_fin', '>=', $request->date_debut);
                });
        }

        return $query->get();
    }

    public function show($id)
    {
        $vehicule = Vehicule::with(['categorie', 'avis.user'])->findOrFail($id);
        $vehicule->note_moyenne = round($vehicule->avis->avg('note'), 1);
        return $vehicule;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'marque'       => 'required|string',
            'modele'       => 'required|string',
            'matricule'    => 'required|string|unique:vehicules',
            'carburant'    => 'required|string',
            'boite'        => 'required|string',
            'prix_jour'    => 'required|numeric|min:0',
            'kilometrage'  => 'nullable|integer|min:0',
            'statut'       => 'nullable|string',
        ]);

        return response()->json(Vehicule::create($data), 201);
    }

    public function update(Request $request, $id)
    {
        $vehicule = Vehicule::findOrFail($id);

        $data = $request->validate([
            'categorie_id' => 'required|exists:categories,id',
            'marque'       => 'required|string',
            'modele'       => 'required|string',
            'matricule'    => 'required|string|unique:vehicules,matricule,' . $id,
            'carburant'    => 'required|string',
            'boite'        => 'required|string',
            'prix_jour'    => 'required|numeric|min:0',
            'kilometrage'  => 'nullable|integer|min:0',
            'statut'       => 'nullable|string',
        ]);

        $vehicule->update($data);
        return $vehicule;
    }

    public function destroy($id)
    {
        Vehicule::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}