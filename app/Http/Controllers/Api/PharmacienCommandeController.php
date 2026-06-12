<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livraison;
use App\Models\Medicament;
use App\Models\LigneMedicament;
use App\Models\User;
use App\Models\Ordonnance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacienCommandeController extends Controller
{
    // Lister toutes les commandes de la pharmacie
    public function index(Request $request)
{
    $user = $request->user();
    $pharmacie = $user->pharmacie;

    // Afficher TOUTES les commandes (sans filtre de statut)
    $commandes = Commande::where('id_pharmacien', $pharmacie->id)
        ->with(['client', 'livraison', 'ligneMedicaments.medicament', 'ordonnance'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($commandes);
}
    // Détail d'une commande
    public function show($id, Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;
    
        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->with([
                'client', 
                'livraison', 
                'ligneMedicaments.medicament', 
                'ordonnance',
                'symptome'  // ← AJOUTER CETTE LIGNE
            ])
            ->first();
    
        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }
        
        return response()->json([
            'message' => 'Commande récupérée',
            'data' => $commande
        ]);
    }

    // Valider une commande + assigner livreur
    public function validerCommande($id, Request $request)
{
    $request->validate([
        'id_livreur' => 'required|exists:users,id'
    ]);

    $user = $request->user();
    $pharmacie = $user->pharmacie;

    $commande = Commande::where('id', $id)
        ->where('id_pharmacien', $pharmacie->id)
        ->with('client')
        ->first();

    if (!$commande) {
        return response()->json(['message' => 'Commande non trouvée'], 404);
    }

    // ⚠️ AJOUTER CETTE CONDITION ⚠️
    if (!in_array($commande->statut, ['en_attente', 'en_attente_livreur'])) {
        return response()->json(['message' => 'Commande non validable (statut: ' . $commande->statut . ')'], 400);
    }

    DB::beginTransaction();

    try {
        $commande->update([
            'statut' => 'validee'
        ]);

        // Vérifier si une livraison existe déjà (cas symptômes)
        $livraison = Livraison::where('id_commande', $commande->id)->first();
        
        if ($livraison) {
            // Mettre à jour la livraison existante
            $livraison->update([
                'statut' => 'en_cours',
                'id_livreur' => $request->id_livreur
            ]);
        } else {
            // Créer une nouvelle livraison
            Livraison::create([
                'adresse_livraison' => $commande->client->adresse,
                'statut' => 'en_cours',
                'id_livreur' => $request->id_livreur,
                'id_commande' => $commande->id
            ]);
        }

        DB::commit();

        return response()->json([
            'message' => 'Commande validée et livreur assigné',
            'commande' => $commande->load('livraison')
        ]);
    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['message' => 'Erreur: ' . $e->getMessage()], 500);
    }
}

    // Refuser une commande
    public function refuserCommande($id, Request $request)
{
    $request->validate([
        'justification' => 'required|string|min:10'
    ]);

    $user = $request->user();
    $pharmacie = $user->pharmacie;

    $commande = Commande::where('id', $id)
        ->where('id_pharmacien', $pharmacie->id)
        ->first();

    if (!$commande) {
        return response()->json(['message' => 'Commande non trouvée'], 404);
    }

    $commande->update([
        'statut' => 'refusee',
        'justification_refus' => $request->justification  // ← AJOUTER CETTE LIGNE
    ]);

    return response()->json([
        'message' => 'Commande refusée',
        'commande' => $commande
    ]);
}

    // Proposer des médicaments pour une commande symptômes
    public function proposerMedicaments($id, Request $request)
    {
        $request->validate([
            'medicaments' => 'required|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.quantite' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->first();

        if (!$commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        DB::beginTransaction();

        try {
            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);

                LigneMedicament::create([
                    'quantite' => $item['quantite'],
                    'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                    'id_commande' => $commande->id,
                    'id_medicament' => $item['id']
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Médicaments proposés avec succès',
                'commande' => $commande->load('ligneMedicaments.medicament')
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

    // Vérifier une ordonnance
    public function verifierOrdonnance($id, Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->with('ordonnance')
            ->first();

        if (!$commande || !$commande->ordonnance) {
            return response()->json(['message' => 'Ordonnance non trouvée'], 404);
        }

        $request->validate([
            'statut' => 'required|in:validee,refusee'
        ]);

        $commande->ordonnance->update([
            'statut' => $request->statut
        ]);

        if ($request->statut == 'validee') {
            $commande->update(['statut' => 'validee']);
        } else {
            $commande->update(['statut' => 'refusee']);
        }

        return response()->json([
            'message' => 'Ordonnance vérifiée',
            'ordonnance' => $commande->ordonnance
        ]);
    }

    // Mettre à jour le stock d'un médicament
    public function mettreAJourStock($id, Request $request)
    {
        $request->validate([
            'quantite_stock' => 'required|integer|min:0'
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $medicament = Medicament::where('id', $id)
            ->where('pharmacien_id', $pharmacie->id)
            ->first();

        if (!$medicament) {
            return response()->json(['message' => 'Médicament non trouvé'], 404);
        }

        $medicament->update([
            'quantite_stock' => $request->quantite_stock
        ]);

        return response()->json([
            'message' => 'Stock mis à jour',
            'medicament' => $medicament
        ]);
    }

    // Lister les livreurs disponibles
    public function livreursDisponibles()
    {
        $livreurs = User::where('role', 'livreur')
            ->get(['id', 'name', 'prenom', 'tel']);

        return response()->json($livreurs);
    }
    //downloadOrdonnance
    public function downloadOrdonnance($id)
{
    $ordonnance = Ordonnance::findOrFail($id);
    $path = storage_path('app/public/' . $ordonnance->fichier);
    
    if (!file_exists($path)) {
        return response()->json(['message' => 'Fichier non trouvé'], 404);
    }
    
    return response()->download($path);
}
// Proposer des médicaments pour une commande ordonnance
public function proposerMedicamentsOrdonnance($id, Request $request)
{
    $request->validate([
        'medicaments' => 'required|array',
        'medicaments.*.id' => 'required|exists:medicaments,id',
        'medicaments.*.quantite' => 'required|integer|min:1'
    ]);

    $user = $request->user();
    $pharmacie = $user->pharmacie;

    $commande = Commande::where('id', $id)
        ->where('id_pharmacien', $pharmacie->id)
        ->first();

    if (!$commande) {
        return response()->json(['message' => 'Commande non trouvée'], 404);
    }

    DB::beginTransaction();

    try {
        foreach ($request->medicaments as $item) {
            $medicament = Medicament::find($item['id']);
            LigneMedicament::create([
                'quantite' => $item['quantite'],
                'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                'id_commande' => $commande->id,
                'id_medicament' => $item['id']
            ]);
        }

        // Utiliser un statut temporaire pour indiquer une proposition en attente
        $commande->update(['statut' => 'proposition']);

        DB::commit();

        return response()->json([
            'message' => 'Médicaments proposés avec succès',
            'commande' => $commande->load('ligneMedicaments.medicament')
        ]);
    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['message' => 'Erreur: ' . $e->getMessage()], 500);
    }
}

// Client accepte la proposition

}