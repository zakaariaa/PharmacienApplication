<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livraison;
use Illuminate\Http\Request;

class LivreurLivraisonController extends Controller
{
    public function consulterCommandesAttribuees(Request $request)
    {
        $user = $request->user();

        $livraisons = Livraison::where('id_livreur', $user->id)
            ->with(['commande.client'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($livraisons);
    }

    public function mettreAJourStatutLivraison($id, Request $request)
    {
        $request->validate([
            'statut' => 'required|in:en_cours,livree,echouee',
        ]);

        $user = $request->user();

        $livraison = Livraison::where('id', $id)
            ->where('id_livreur', $user->id)
            ->first();

        if (! $livraison) {
            return response()->json(['message' => 'Livraison non trouvée'], 404);
        }

        if ($request->statut == 'echouee') {
            $request->validate([
                'justification' => 'required|string|min:10',
            ]);
            $livraison->justification = $request->justification;
        }

        $livraison->statut = $request->statut;
        $livraison->save();

        // Mettre à jour le statut de la commande
        if ($request->statut == 'livree') {
            $livraison->commande->update(['statut' => Commande::STATUT_LIVREE]);
        } elseif ($request->statut == 'echouee') {
            $livraison->commande->update(['statut' => Commande::STATUT_REFUSEE]);
        } else {
            $livraison->commande->update(['statut' => Commande::STATUT_EN_LIVRAISON]);
        }

        return response()->json([
            'message' => 'Statut mis à jour',
            'livraison' => $livraison,
        ]);
    }
}
