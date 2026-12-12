<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PharmacienAuthController extends Controller
{
    // Connexion
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', 'pharmacien')
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect',
            ], 401);
        }

        $token = $user->createToken('pharmacien-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'tel' => $user->tel,
                'role' => $user->role,
            ],
            'token' => $token,
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnexion réussie']);
    }

    // Profil
    public function profil(Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'tel' => $user->tel,
            'adresse' => $user->adresse,
            'pharmacie' => $pharmacie ? [
                'id' => $pharmacie->id,
                'nom_pharmacie' => $pharmacie->nom_pharmacie,
                'statut_pharmacie' => $pharmacie->statut_pharmacie,
            ] : null,
        ]);
    }

    public function getStatut(Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;

        return response()->json([
            'statut_pharmacie' => $pharmacie ? $pharmacie->statut_pharmacie : 'ferme',
        ]);
    }

    public function updateStatut(Request $request)
    {
        $request->validate([
            'statut_pharmacie' => 'required|in:ouvert,ferme',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        if (! $pharmacie) {
            return response()->json(['message' => 'Pharmacie non trouvée'], 404);
        }

        $pharmacie->statut_pharmacie = $request->statut_pharmacie;
        $pharmacie->save();

        return response()->json([
            'message' => 'Statut mis à jour',
            'statut_pharmacie' => $pharmacie->statut_pharmacie,
        ]);
    }
}
