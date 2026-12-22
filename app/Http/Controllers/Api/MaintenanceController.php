<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        return Maintenance::with('vehicule')->get();
    }

    public function show($id)
    {
        return Maintenance::with('vehicule')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicule_id'      => 'required|exists:vehicules,id',
            'type'             => 'required|string',
            'date_maintenance' => 'required|date',
            'cout'             => 'required|numeric|min:0',
        ]);

        return response()->json(Maintenance::create($data), 201);
    }

    public function update(Request $request, $id)
    {
        $maintenance = Maintenance::findOrFail($id);

        $data = $request->validate([
            'vehicule_id'      => 'required|exists:vehicules,id',
            'type'             => 'required|string',
            'date_maintenance' => 'required|date',
            'cout'             => 'required|numeric|min:0',
        ]);

        $maintenance->update($data);
        return $maintenance;
    }

    public function destroy($id)
    {
        Maintenance::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}