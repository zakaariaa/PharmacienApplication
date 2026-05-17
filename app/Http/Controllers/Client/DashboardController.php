<?php
// app/Http/Controllers/Client/DashboardController.php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les commandes du client
        $commandes = $user->commandes()->orderBy('created_at', 'desc')->get();
        
        // Statistiques
        $stats = [
            'total_commandes' => $user->commandes()->count(),
            'commandes_livrees' => $user->commandes()->where('statut', 'livree')->count(),
            'commandes_en_cours' => $user->commandes()->whereIn('statut', ['validee', 'preparation', 'livraison'])->count(),
        ];
        
        return view('client.dashboard', compact('user', 'commandes', 'stats'));
    }
    
    public function commandes()
    {
        $user = Auth::user();
        $commandes = $user->commandes()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('client.commandes', compact('commandes'));
    }
    
    public function suivreCommande($id)
    {
        $commande = Auth::user()->commandes()->findOrFail($id);
        
        return view('client.suivi-commande', compact('commande'));
    }
    
    public function nouvelleCommande()
    {
        return view('client.nouvelle-commande');
    }
    
    public function telechargerOrdonnance(Request $request)
    {
        $request->validate([
            'ordonnance' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'pharmacie_id' => 'required|exists:users,id'
        ]);
        
        $path = $request->file('ordonnance')->store('ordonnances', 'public');
        
        // Créer la commande avec ordonnance
        $commande = Auth::user()->commandes()->create([
            'pharmacien_id' => $request->pharmacie_id,
            'date_commande' => now(),
            'statut' => 'en_attente',
            'methode_paiement' => 'livraison',
            'type_commande' => 'ordonnance'
        ]);
        
        // Créer l'ordonnance
        $commande->ordonnance()->create([
            'fichier' => $path,
            'date_telechargement' => now(),
            'statut' => 'en_attente'
        ]);
        
        return redirect()->route('client.commandes')->with('success', 'Ordonnance téléchargée avec succès !');
    }
}