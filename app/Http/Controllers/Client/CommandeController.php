<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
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
}
