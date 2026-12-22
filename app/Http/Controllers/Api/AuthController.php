<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|min:6',
            'telephone'     => 'nullable|string',
            'cin'           => 'required|string',
            'permis_numero' => 'required|string',
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data); // role = client par défaut

        $token = $user->createToken('token')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email ola mot de passe ghalat'], 401);
        }

        if ($user->bloque) {
            return response()->json(['message' => 'Compte bloqué'], 403);
        }

        $token = $user->createToken('token')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté']);
    }

    public function me(Request $request)
    {
        return $request->user();
    }

    // client ybddl ma3lomato
    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string',
            'email'         => 'required|email|unique:users,email,' . $request->user()->id,
            'telephone'     => 'nullable|string',
            'cin'           => 'nullable|string',
            'permis_numero' => 'nullable|string',
        ]);

        $request->user()->update($data);

        return $request->user();
    }

    // client ybddl mot de passe
    public function changePassword(Request $request)
    {
        $request->validate([
            'ancien_password'  => 'required',
            'nouveau_password' => 'required|min:6',
        ]);

        if (!Hash::check($request->ancien_password, $request->user()->password)) {
            return response()->json(['message' => 'Ancien mot de passe ghalat'], 422);
        }

        $request->user()->update([
            'password' => Hash::make($request->nouveau_password),
        ]);

        return response()->json(['message' => 'Mot de passe modifié']);
    }
}