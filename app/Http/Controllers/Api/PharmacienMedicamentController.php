<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use Illuminate\Http\Request;

class PharmacienMedicamentController extends Controller
{
    // Liste des médicaments
    public function index(Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;
        
        $medicaments = Medicament::where('pharmacien_id', $pharmacie->id)->get();
        
        return response()->json($medicaments);
    }
    
    // Ajouter un médicament
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'necessite_ordonnance' => 'boolean',
            'description' => 'nullable|string'
        ]);
        
        $user = $request->user();
        $pharmacie = $user->pharmacie;
        
        $medicament = Medicament::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix_unitaire' => $request->prix_unitaire,
            'quantite_stock' => $request->quantite_stock,
            'necessite_ordonnance' => $request->necessite_ordonnance ?? false,
            'pharmacien_id' => $pharmacie->id
        ]);
        
        return response()->json([
            'message' => 'Médicament ajouté',
            'medicament' => $medicament
        ], 201);
    }
    
    // Modifier un médicament
    public function update($id, Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;
        
        $medicament = Medicament::where('id', $id)
            ->where('pharmacien_id', $pharmacie->id)
            ->first();
            
        if (!$medicament) {
            return response()->json(['message' => 'Médicament non trouvé'], 404);
        }
        
        $medicament->update($request->only([
            'nom', 'description', 'prix_unitaire', 'quantite_stock', 'necessite_ordonnance'
        ]));
        
        return response()->json([
            'message' => 'Médicament modifié',
            'medicament' => $medicament
        ]);
    }
    
    // Supprimer un médicament
    public function destroy($id, Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;
        
        $medicament = Medicament::where('id', $id)
            ->where('pharmacien_id', $pharmacie->id)
            ->first();
            
        if (!$medicament) {
            return response()->json(['message' => 'Médicament non trouvé'], 404);
        }
        
        $medicament->delete();
        
        return response()->json(['message' => 'Médicament supprimé']);
    }
}