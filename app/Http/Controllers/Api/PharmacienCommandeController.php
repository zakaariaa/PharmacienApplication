<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\LigneMedicament;
use App\Models\Livraison;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacienCommandeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commandes = Commande::where('id_pharmacien', $pharmacie->id)
            ->with(['client', 'livraison', 'ligneMedicaments.medicament', 'ordonnance'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($commandes);
    }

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
                'symptome',
            ])
            ->first();

        if (! $commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        return response()->json([
            'message' => 'Commande récupérée',
            'data' => $commande,
        ]);
    }

    public function validerCommande($id, Request $request)
    {
        $request->validate([
            'id_livreur' => 'required|exists:users,id',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->with('client')
            ->with('ligneMedicaments.medicament')
            ->first();

        if (! $commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        // ========== VÉRIFICATION POUR ORDONNANCE ==========
        if ($commande->type_commande == 'ordonnance') {
            // Vérifier le statut
            if ($commande->statut != 'en_attente') {
                return response()->json(['message' => 'Commande non validable (statut: '.$commande->statut.')'], 400);
            }

            // ⚠️ Vérifier que des médicaments ont été proposés
            if ($commande->ligneMedicaments->count() == 0) {
                return response()->json([
                    'message' => 'Impossible de valider : vous devez d\'abord proposer des médicaments pour cette ordonnance.',
                ], 400);
            }
        }
        // ==============================================

        // Pour SELECTION : validation directe
        if ($commande->type_commande == 'selection') {
            if ($commande->statut != 'en_attente') {
                return response()->json(['message' => 'Commande non validable (statut: '.$commande->statut.')'], 400);
            }
        }

        // Pour SYMPTOMES : validation seulement si en_cours
        if ($commande->type_commande == 'symptomes') {
            if ($commande->statut != 'en_cours') {
                return response()->json(['message' => 'Commande non validable (statut: '.$commande->statut.')'], 400);
            }
        }

        DB::beginTransaction();

        try {
            // Mettre à jour le stock
            foreach ($commande->ligneMedicaments as $ligne) {
                $medicament = $ligne->medicament;
                if ($medicament) {
                    $nouveauStock = $medicament->quantite_stock - $ligne->quantite;
                    if ($nouveauStock < 0) {
                        throw new \Exception('Stock insuffisant pour le médicament: '.$medicament->nom.' (stock: '.$medicament->quantite_stock.', demandé: '.$ligne->quantite.')');
                    }
                    $medicament->update(['quantite_stock' => $nouveauStock]);
                }
            }

            $commande->update(['statut' => Commande::STATUT_VALIDEE]);

            $livraison = Livraison::where('id_commande', $commande->id)->first();

            if ($livraison) {
                $livraison->update([
                    'statut' => 'en_attente',
                    'id_livreur' => $request->id_livreur,
                ]);
            } else {
                Livraison::create([
                    'adresse_livraison' => $commande->client->adresse,
                    'statut' => 'en_attente',
                    'id_livreur' => $request->id_livreur,
                    'id_commande' => $commande->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Commande validée, livreur assigné et stock mis à jour',
                'commande' => $commande->load('livraison'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['message' => 'Erreur: '.$e->getMessage()], 500);
        }
    }

    public function refuserCommande($id, Request $request)
    {
        $request->validate([
            'justification' => 'required|string|min:3',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->first();

        if (! $commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $commande->update([
            'statut' => Commande::STATUT_REFUSEE,
            'justification_refus' => $request->justification,
        ]);

        return response()->json([
            'message' => 'Commande refusée',
            'commande' => $commande,
        ]);
    }

    public function proposerMedicaments($id, Request $request)
    {
        $request->validate([
            'medicaments' => 'required|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.quantite' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->first();

        if (! $commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        DB::beginTransaction();

        try {
            // Vérifier le stock avant de proposer
            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                if (! $medicament) {
                    throw new \Exception('Médicament non trouvé: ID '.$item['id']);
                }
                if ($medicament->quantite_stock < $item['quantite']) {
                    throw new \Exception('Stock insuffisant pour: '.$medicament->nom.' (stock: '.$medicament->quantite_stock.', demandé: '.$item['quantite'].')');
                }
            }

            // Ajouter les lignes de commande
            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                LigneMedicament::create([
                    'quantite' => $item['quantite'],
                    'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                    'id_commande' => $commande->id,
                    'id_medicament' => $item['id'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Médicaments proposés avec succès',
                'commande' => $commande->load('ligneMedicaments.medicament'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['message' => 'Erreur: '.$e->getMessage()], 500);
        }
    }

    public function proposerMedicamentsOrdonnance($id, Request $request)
    {
        $request->validate([
            'medicaments' => 'required|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.quantite' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $commande = Commande::where('id', $id)
            ->where('id_pharmacien', $pharmacie->id)
            ->first();

        if (! $commande) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        DB::beginTransaction();

        try {
            // Vérifier le stock avant de proposer
            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                if (! $medicament) {
                    throw new \Exception('Médicament non trouvé: ID '.$item['id']);
                }
                if ($medicament->quantite_stock < $item['quantite']) {
                    throw new \Exception('Stock insuffisant pour: '.$medicament->nom.' (stock: '.$medicament->quantite_stock.', demandé: '.$item['quantite'].')');
                }
            }

            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                LigneMedicament::create([
                    'quantite' => $item['quantite'],
                    'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                    'id_commande' => $commande->id,
                    'id_medicament' => $item['id'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Médicaments proposés avec succès',
                'commande' => $commande->load('ligneMedicaments.medicament'),
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['message' => 'Erreur: '.$e->getMessage()], 500);
        }
    }

    public function downloadOrdonnance($id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $path = storage_path('app/public/'.$ordonnance->fichier);

        if (! file_exists($path)) {
            return response()->json(['message' => 'Fichier non trouvé'], 404);
        }

        return response()->download($path);
    }

    public function livreursDisponibles()
    {
        $livreurs = User::where('role', 'livreur')
            ->get(['id', 'name', 'prenom', 'tel']);

        return response()->json($livreurs);
    }

    public function mettreAJourStock($id, Request $request)
    {
        $request->validate([
            'quantite_stock' => 'required|integer|min:0',
        ]);

        $user = $request->user();
        $pharmacie = $user->pharmacie;

        $medicament = Medicament::where('id', $id)
            ->where('pharmacien_id', $pharmacie->id)
            ->first();

        if (! $medicament) {
            return response()->json(['message' => 'Médicament non trouvé'], 404);
        }

        $medicament->update([
            'quantite_stock' => $request->quantite_stock,
        ]);

        return response()->json([
            'message' => 'Stock mis à jour avec succès',
            'medicament' => $medicament,
        ]);
    }
}
