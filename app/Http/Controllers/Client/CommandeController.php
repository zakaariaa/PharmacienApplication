<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Pharmacie;
use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    public function index()
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();
        
        // Récupérer toutes les commandes du client
        $commandes = Commande::where('id_client', $user->id)
            ->with('pharmacien') // Charger la relation pharmacien
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('client.commandes', compact('user', 'commandes'));
    }
    
    public function show($id)
    {
        $user = Auth::user();
        
        // Récupérer une commande spécifique
        $commande = Commande::where('id_client', $user->id)
            ->with(['pharmacien', 'ligneMedicaments.medicament', 'livraison'])
            ->findOrFail($id);
        
        return view('client.commande-detail', compact('user', 'commande'));
    }
    // Étape 1 : Afficher les pharmacies
public function choisirPharmacie(Request $request)
{
    $user = Auth::user();
    
    // Récupérer le terme de recherche
    $search = $request->get('search');
    
    // Requête avec recherche
    $query = Pharmacie::with('pharmacien');
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nom_pharmacie', 'like', "%{$search}%")
              ->orWhereHas('pharmacien', function($q2) use ($search) {
                  $q2->where('adresse', 'like', "%{$search}%")
                     ->orWhere('name', 'like', "%{$search}%");
              });
        });
    }
    
    $pharmacies = $query->get();
    
    return view('client.choisir-pharmacie', compact('user', 'pharmacies', 'search'));
}

// Étape 2 : Afficher les types de commande
public function choisirType($id)
{
    $user = Auth::user();
    $pharmacie = Pharmacie::findOrFail($id);
    
    return view('client.choisir-type', compact('user', 'pharmacie'));
}

// Formulaire ordonnance
public function formOrdonnance($id)
{
    $user = Auth::user();
    $pharmacie = Pharmacie::findOrFail($id);
    
    return view('client.form-ordonnance', compact('user', 'pharmacie'));
}

// Formulaire sélection
public function formSelection($id)
{
    $user = Auth::user();
    $pharmacie = Pharmacie::findOrFail($id);
    $medicaments = Medicament::where('pharmacien_id', $pharmacie->user_id)->get();
    
    return view('client.form-selection', compact('user', 'pharmacie', 'medicaments'));
}

// Formulaire symptômes
public function formSymptomes($id)
{
    $user = Auth::user();
    $pharmacie = Pharmacie::findOrFail($id);
    
    return view('client.form-symptomes', compact('user', 'pharmacie'));
}
}