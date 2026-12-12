<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livraison;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\Pharmacie;
use App\Models\Symptome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $commandes = Commande::where('id_client', $user->id)
            ->with('pharmacien')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.commandes', compact('user', 'commandes'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $commande = Commande::where('id_client', $user->id)
            ->with(['pharmacien', 'ligneMedicaments.medicament', 'livraison', 'symptome'])
            ->findOrFail($id);

        return view('client.commande-detail', compact('user', 'commande'));
    }

    public function choisirPharmacie(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Pharmacie::with('pharmacien')->where('statut_pharmacie', 'ouvert');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom_pharmacie', 'like', "%{$search}%")
                    ->orWhereHas('pharmacien', function ($q2) use ($search) {
                        $q2->where('adresse', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $pharmacies = $query->get();

        return view('client.choisir-pharmacie', compact('user', 'pharmacies', 'search'));
    }

    public function choisirType($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);

        return view('client.choisir-type', compact('user', 'pharmacie'));
    }

    public function formOrdonnance($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);

        return view('client.form-ordonnance', compact('user', 'pharmacie'));
    }

    public function storeOrdonnance(Request $request)
    {
        $request->validate([
            'pharmacie_id' => 'required|exists:pharmaciens,id',
            'ordonnance' => 'required|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $path = $request->file('ordonnance')->store('ordonnances', 'public');

            $ordonnance = Ordonnance::create([
                'fichier' => $path,
                'date_telechargement' => now(),
                'statut' => 'en_attente',
            ]);

            $commande = Commande::create([
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
                'date_commande' => now(),
                'statut' => Commande::STATUT_EN_ATTENTE,
                'methode_paiement' => 'livraison',
                'type_commande' => 'ordonnance',
                'id_ordonnance' => $ordonnance->id,
            ]);

            DB::commit();

            return redirect()->route('client.commandes')
                ->with('success', 'Ordonnance envoyée avec succès !');

        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Erreur lors de l\'envoi: '.$e->getMessage());
        }
    }

    public function formSelection($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);
        $medicaments = Medicament::where('pharmacien_id', $pharmacie->id)->get();

        return view('client.form-selection', compact('user', 'pharmacie', 'medicaments'));
    }

    public function storeSelection(Request $request)
    {
        $request->validate([
            'pharmacie_id' => 'required|exists:pharmaciens,id',
            'medicaments' => 'required|json',
        ]);

        $medicaments = json_decode($request->medicaments, true);

        DB::beginTransaction();

        try {
            // Vérifier le stock avant de créer la commande
            foreach ($medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                if (! $medicament) {
                    throw new \Exception('Médicament non trouvé: ID '.$item['id']);
                }
                if ($medicament->quantite_stock < $item['quantite']) {
                    throw new \Exception('Stock insuffisant pour: '.$medicament->nom.' (stock: '.$medicament->quantite_stock.', demandé: '.$item['quantite'].')');
                }
            }

            $commande = Commande::create([
                'date_commande' => now(),
                'statut' => Commande::STATUT_EN_ATTENTE,
                'methode_paiement' => 'cash',
                'type_commande' => 'selection',
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
            ]);

            foreach ($medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                if ($medicament && ! $medicament->necessite_ordonnance) {
                    $commande->ligneMedicaments()->create([
                        'id_medicament' => $item['id'],
                        'quantite' => $item['quantite'],
                        'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('client.commandes')
                ->with('success', 'Votre commande a été enregistrée avec succès !');

        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Erreur: '.$e->getMessage());
        }
    }

    public function formSymptomes($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);

        return view('client.form-symptomes', compact('user', 'pharmacie'));
    }

    public function storeSymptomes(Request $request)
    {
        $request->validate([
            'pharmacie_id' => 'required|exists:pharmaciens,id',
            'description' => 'required|string|min:10',
            'allergies' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $commande = Commande::create([
                'date_commande' => now(),
                'statut' => Commande::STATUT_EN_ATTENTE,
                'methode_paiement' => 'cash',
                'type_commande' => 'symptomes',
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
            ]);

            Symptome::create([
                'description' => $request->description,
                'allergies' => $request->allergies,
                'id_client' => Auth::id(),
                'id_commande' => $commande->id,
            ]);

            DB::commit();

            return redirect()->route('client.commandes')
                ->with('success', 'Votre demande a été envoyée au pharmacien !');

        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Erreur: '.$e->getMessage());
        }
    }

    public function suiviLivraison($id)
    {
        $user = Auth::user();
        $commande = Commande::where('id_client', $user->id)
            ->with(['pharmacien', 'ligneMedicaments.medicament', 'livraison'])
            ->findOrFail($id);

        return view('client.suivi-livraison', compact('user', 'commande'));
    }

    public function accepterProposition($id)
    {
        $commande = Commande::where('id', $id)
            ->where('id_client', Auth::id())
            ->first();

        if (! $commande) {
            return redirect()->back()->with('error', 'Commande non trouvée');
        }

        if ($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() > 0 && $commande->statut == Commande::STATUT_EN_ATTENTE) {
            $commande->update(['statut' => Commande::STATUT_EN_COURS]);

            Livraison::create([
                'adresse_livraison' => Auth::user()->adresse ?? '',
                'statut' => 'en_attente',
                'id_commande' => $commande->id,
                'id_livreur' => null,
            ]);

            return redirect()->back()->with('success', 'Proposition acceptée ! En attente d\'un livreur.');
        }

        return redirect()->back()->with('error', 'Action non autorisée');
    }

    public function refuserProposition($id)
    {
        $commande = Commande::where('id', $id)
            ->where('id_client', Auth::id())
            ->first();

        if (! $commande) {
            return redirect()->back()->with('error', 'Commande non trouvée');
        }

        if (($commande->type_commande == 'symptomes' || $commande->type_commande == 'ordonnance') &&
            $commande->ligneMedicaments->count() > 0 &&
            $commande->statut == Commande::STATUT_EN_ATTENTE) {
            $commande->update(['statut' => Commande::STATUT_REFUSEE]);

            return redirect()->back()->with('success', 'Proposition refusée');
        }

        return redirect()->back()->with('error', 'Action non autorisée');
    }
}
