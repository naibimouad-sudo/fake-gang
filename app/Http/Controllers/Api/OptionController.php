<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index()
    {
        return Option::all();
    }

    public function show($id)
    {
        return Option::findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string',
            'prix_jour' => 'required|numeric|min:0',
        ]);

        return response()->json(Option::create($data), 201);
    }

    public function update(Request $request, $id)
    {
        $option = Option::findOrFail($id);

        $data = $request->validate([
            'nom'       => 'required|string',
            'prix_jour' => 'required|numeric|min:0',
        ]);

        $option->update($data);
        return $option;
    }

    public function destroy($id)
    {
        Option::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}