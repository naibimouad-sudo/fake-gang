<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class ClientController extends Controller
{
    public function index()
    {
        return User::where('role', 'client')->get();
    }

    public function show($id)
    {
        return User::where('role', 'client')->with('reservations')->findOrFail($id);
    }

    // bloquer <-> débloquer
    public function bloquer($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $client->update(['bloque' => !$client->bloque]);

        return $client;
    }
}