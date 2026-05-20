<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Pharmacie;
use App\Models\Medicament;
use App\Models\Symptome;
use App\Models\LigneCommande;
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
            
            // Créer la commande
            $commande = Commande::create([
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
                'date_commande' => now(),
                'statut' => 'en_attente',
                'methode_paiement' => 'livraison',
                'type_commande' => 'ordonnance'
            ]);
            
            // Créer l'ordonnance associée
            $commande->ordonnance()->create([
                'fichier' => $path,
                'date_telechargement' => now(),
                'statut' => 'en_attente',
                'id_client' => Auth::id(),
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
        $medicaments = Medicament::where('pharmacien_id', $pharmacie->user_id)->get();
        
        return view('client.form-selection', compact('user', 'pharmacie', 'medicaments'));
    }
    
    // TRAITEMENT SÉLECTION
    public function storeSelection(Request $request)
    {
        $request->validate([
            'pharmacie_id' => 'required|exists:pharmaciens,id',
            'medicaments' => 'required|array|min:1',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.quantite' => 'required|integer|min:1',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande
            $commande = Commande::create([
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
                'date_commande' => now(),
                'statut' => 'en_attente',
                'methode_paiement' => 'livraison',
                'type_commande' => 'selection'
            ]);
            
            $total = 0;
            
            // Ajouter les lignes de commande
            foreach ($request->medicaments as $item) {
                $medicament = Medicament::find($item['id']);
                
                LigneCommande::create([
                    'commande_id' => $commande->id,
                    'medicament_id' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $medicament->prix_unitaire,
                    'prix_total' => $medicament->prix_unitaire * $item['quantite'],
                ]);
                
                $total += $medicament->prix_unitaire * $item['quantite'];
            }
            
            DB::commit();
            
            return redirect()->route('client.suivi-commande', $commande->id)
                ->with('success', 'Commande créée ! Total: ' . number_format($total, 2) . ' MAD');
                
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
            'age' => 'required|integer|min:0|max:120',
            'description' => 'required|string|min:10',
            'allergies' => 'nullable|string',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande
            $commande = Commande::create([
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
                'date_commande' => now(),
                'statut' => 'en_attente',
                'methode_paiement' => 'livraison',
                'type_commande' => 'symptomes'
            ]);
            
            // Créer le symptôme associé
            $commande->symptome()->create([
                'id_client' => Auth::id(),
                'id_pharmacien' => $request->pharmacie_id,
                'description' => $request->description,
                'age' => $request->age,
                'allergies' => $request->allergies,
                'statut' => 'en_attente'
            ]);
            
            DB::commit();
            
            return redirect()->route('client.commandes')
                ->with('success', 'Votre demande a été envoyée au pharmacien. Il vous proposera des médicaments adaptés.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}