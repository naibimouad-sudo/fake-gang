<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return Categorie::all();
    }

    public function show($id)
    {
        return Categorie::with('vehicules')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => 'required|string',
            'description' => 'nullable|string',
        ]);

        return response()->json(Categorie::create($data), 201);
    }

    public function update(Request $request, $id)
    {
        $categorie = Categorie::findOrFail($id);

        $data = $request->validate([
            'nom'         => 'required|string',
            'description' => 'nullable|string',
        ]);

        $categorie->update($data);
        return $categorie;
    }

    public function destroy($id)
    {
        Categorie::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}