<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    // GET /api/avis?vehicule_id=1
    public function index(Request $request)
    {
        $query = Avis::with('user:id,name');

        if ($request->vehicule_id) {
            $query->where('vehicule_id', $request->vehicule_id);
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'note'        => 'required|integer|between:1,5',
            'commentaire' => 'nullable|string',
        ]);

        $data['user_id'] = $request->user()->id;

        return response()->json(Avis::create($data), 201);
    }
}