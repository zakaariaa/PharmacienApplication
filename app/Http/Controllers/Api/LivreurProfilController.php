<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LivreurProfilController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        
        if ($user->role !== 'livreur') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'tel' => 'sometimes|string|max:20'
        ]);
        
        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('prenom')) {
            $user->prenom = $request->prenom;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        if ($request->has('tel')) {
            $user->tel = $request->tel;
        }
        
        $user->save();
        
        return response()->json($user);
    }
}