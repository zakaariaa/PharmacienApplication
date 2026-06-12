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
                'symptome'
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

    // ========== CORRECTION ICI ==========
    // Pour SELECTION et ORDONNANCE : statut doit être "en_attente"
    // Pour SYMPTOMES : statut doit être "en_cours"
    if ($commande->type_commande == "selection" || $commande->type_commande == "ordonnance")
    {
        if ($commande->statut != "en_attente") {
            return response()->json(['message' => 'Commande non validable (statut: ' . $commande->statut . ')'], 400);
        }
    }
    else // SYMPTOMES
    {
        if ($commande->statut != "en_cours") {
            return response()->json(['message' => 'Commande non validable (statut: ' . $commande->statut . ')'], 400);
        }
    }
    // ====================================

    DB::beginTransaction();

    try {
        $commande->update(['statut' => Commande::STATUT_VALIDEE]);

        $livraison = Livraison::where('id_commande', $commande->id)->first();

        if ($livraison) {
            $livraison->update([
                'statut' => 'en_attente',
                'id_livreur' => $request->id_livreur
            ]);
        } else {
            Livraison::create([
                'adresse_livraison' => $commande->client->adresse,
                'statut' => 'en_attente',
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

    public function refuserCommande($id, Request $request)
    {
        $request->validate([
            'justification' => 'required|string|min:3'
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
            'statut' => Commande::STATUT_REFUSEE,
            'justification_refus' => $request->justification
        ]);

        return response()->json([
            'message' => 'Commande refusée',
            'commande' => $commande
        ]);
    }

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

    public function downloadOrdonnance($id)
    {
        $ordonnance = Ordonnance::findOrFail($id);
        $path = storage_path('app/public/' . $ordonnance->fichier);

        if (!file_exists($path)) {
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
}