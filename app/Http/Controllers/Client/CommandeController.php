<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Pharmacie;
use App\Models\Medicament;
use App\Models\Symptome;
use App\Models\LigneCommande;
use App\Models\Livraison;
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
            ->with(['pharmacien', 'ligneMedicaments.medicament', 'livraison'])
            ->findOrFail($id);
        
        return view('client.commande-detail', compact('user', 'commande'));
    }
    
    // Étape 1 : Afficher les pharmacies
    public function choisirPharmacie(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        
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
    
    // TRAITEMENT ORDONNANCE
   public function storeOrdonnance(Request $request)
{
    $request->validate([
        'pharmacie_id' => 'required|exists:pharmaciens,id',
        'ordonnance' => 'required|file|mimes:pdf,jpg,png,jpeg|max:5120',
    ]);
    
    DB::beginTransaction();
    
    try {
        // Sauvegarder le fichier
        $path = $request->file('ordonnance')->store('ordonnances', 'public');
        
        // Créer l'ordonnance D'ABORD
        $ordonnance = \App\Models\Ordonnance::create([
            'fichier' => $path,
            'date_telechargement' => now(),
            'statut' => 'en_attente',
        ]);

        // Créer la commande AVEC id_ordonnance
        $commande = Commande::create([
            'id_client' => Auth::id(),
            'id_pharmacien' => $request->pharmacie_id,
            'date_commande' => now(),
            'statut' => 'en_attente',
            'methode_paiement' => 'livraison',
            'type_commande' => 'ordonnance',
            'id_ordonnance' => $ordonnance->id,
        ]);
        
        DB::commit();
        
        return redirect()->route('client.commandes')
            ->with('success', 'Ordonnance envoyée avec succès !');
            
    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Erreur lors de l\'envoi: ' . $e->getMessage());
    }
}
    
    // Formulaire sélection
    public function formSelection($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);
        $medicaments = Medicament::where('pharmacien_id', $pharmacie->id)->get();
        
        return view('client.form-selection', compact('user', 'pharmacie', 'medicaments'));
    }
    
    // TRAITEMENT SÉLECTION
   public function storeSelection(Request $request)
{
    $request->validate([
        'pharmacie_id' => 'required|exists:pharmaciens,id',
        'medicaments' => 'required|json'
    ]);
    
    $medicaments = json_decode($request->medicaments, true);
    
    DB::beginTransaction();
    
    try {
        // Créer la commande
        $commande = Commande::create([
            'date_commande' => now(),
            'statut' => 'en_attente',
            'methode_paiement' => 'cash',
            'type_commande' => 'selection',
            'id_client' => Auth::id(),
            'id_pharmacien' => $request->pharmacie_id
        ]);
        
        // Ajouter les lignes de commande
        foreach($medicaments as $item) {
            $medicament = Medicament::find($item['id']);
            if($medicament && !$medicament->necessite_ordonnance) {
                $commande->ligneMedicaments()->create([
                    'id_medicament' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_total' => $medicament->prix_unitaire * $item['quantite']
                ]);
            }
        }
        
        DB::commit();
        
        return redirect()->route('client.commandes')
            ->with('success', 'Votre commande a été enregistrée avec succès !');
            
    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Erreur: ' . $e->getMessage());
    }
}
    // Formulaire symptômes
    public function formSymptomes($id)
    {
        $user = Auth::user();
        $pharmacie = Pharmacie::findOrFail($id);
        
        return view('client.form-symptomes', compact('user', 'pharmacie'));
    }
    
    // TRAITEMENT SYMPTÔMES
 public function storeSymptomes(Request $request)
{
    $request->validate([
        'pharmacie_id' => 'required|exists:pharmaciens,id',
        'description' => 'required|string|min:10',
        'allergies' => 'nullable|string'
    ]);
    
    // Créer la commande
    $commande = Commande::create([
        'date_commande' => now(),
        'statut' => 'en_attente',
        'methode_paiement' => 'cash',
        'type_commande' => 'symptomes',
        'id_client' => Auth::id(),
        'id_pharmacien' => $request->pharmacie_id
    ]);
    
    // Enregistrer les symptômes (sans id_commande)
    Symptome::create([
        'description' => $request->description,
        'allergies' => $request->allergies,
        'id_client' => Auth::id()
    ]);
    
    return redirect()->route('client.commandes')
        ->with('success', 'Votre demande a été envoyée au pharmacien !');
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

    if (!$commande) {
        return redirect()->back()->with('error', 'Commande non trouvée');
    }

    // Pour commande symptômes
    if ($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() > 0 && $commande->statut == 'en_attente')
    {
        // Changer le statut
        $commande->update(['statut' => 'en_attente_livreur']);
        
        // Créer la livraison
        Livraison::create([
            'adresse_livraison' => Auth::user()->adresse ?? '',
            'statut' => 'en_attente',
            'id_commande' => $commande->id,
            'id_livreur' => null
        ]);
        
        return redirect()->back()->with('success', 'Proposition acceptée ! La commande va être livrée.');
    }
    
    // Pour commande ordonnance
    if ($commande->type_commande == 'ordonnance' && $commande->ligneMedicaments->count() > 0 && $commande->statut == 'en_attente_validation')
    {
        $commande->update(['statut' => 'validee']);
        
        Livraison::create([
            'adresse_livraison' => Auth::user()->adresse ?? '',
            'statut' => 'en_attente',
            'id_commande' => $commande->id,
            'id_livreur' => null
        ]);
        
        return redirect()->back()->with('success', 'Proposition acceptée !');
    }

    return redirect()->back()->with('error', 'Action non autorisée');
}

public function refuserProposition($id)
{
    $commande = Commande::where('id', $id)
        ->where('id_client', Auth::id())
        ->first();
        
    if (!$commande) {
        return redirect()->back()->with('error', 'Commande non trouvée');
    }
    
    if (($commande->type_commande == 'symptomes' || $commande->type_commande == 'ordonnance') && 
        $commande->ligneMedicaments->count() > 0 && 
        in_array($commande->statut, ['en_attente', 'en_attente_validation']))
    {
        $commande->update(['statut' => 'refusee']);
        return redirect()->back()->with('success', 'Proposition refusée');
    }
    
    return redirect()->back()->with('error', 'Action non autorisée');
}
}