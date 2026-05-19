<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Commande;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les commandes du client
        $commandes = Commande::where('id_client', $user->id)
            ->with('pharmacien')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Statistiques
        $stats = [
            'total_commandes' => $commandes->count(),
            'commandes_livrees' => $commandes->where('statut', 'livree')->count(),
            'commandes_en_cours' => $commandes->whereIn('statut', ['en_attente', 'validee', 'preparation', 'livraison'])->count(),
        ];
        
        // Dernières commandes (5 dernières)
        $dernieres_commandes = $commandes->take(5);
        
        // Retourner la vue avec les bonnes variables
        return view('dashboard', compact('user', 'stats', 'dernieres_commandes'));
    }
}