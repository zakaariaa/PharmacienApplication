<?php

use App\Http\Controllers\Api\PharmacienAuthController;
use App\Http\Controllers\Api\LivreurProfilController;
use App\Http\Controllers\Api\PharmacienCommandeController;
use App\Http\Controllers\Api\PharmacienMedicamentController;
use App\Http\Controllers\Api\LivreurAuthController;
use App\Http\Controllers\Api\LivreurLivraisonController;
use Illuminate\Support\Facades\Route;

// ==================== API PHARMACIEN (Desktop C#) ====================
Route::post('/pharmacien/login', [PharmacienAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pharmacien/logout', [PharmacienAuthController::class, 'logout']);
    Route::get('/pharmacien/profil', [PharmacienAuthController::class, 'profil']);
    Route::put('/pharmacien/profil', [PharmacienAuthController::class, 'updateProfil']);

    // STATUT PHARMACIE
    Route::get('/pharmacien/statut', [PharmacienAuthController::class, 'getStatut']);
    Route::put('/pharmacien/statut', [PharmacienAuthController::class, 'updateStatut']);
    
    // Proposer médicaments pour ordonnance
    Route::post('/pharmacien/commande/{id}/proposer-ordonnance', [PharmacienCommandeController::class, 'proposerMedicamentsOrdonnance']);
    
    // Commandes
    Route::get('/pharmacien/commandes', [PharmacienCommandeController::class, 'index']);
    Route::get('/pharmacien/commande/{id}', [PharmacienCommandeController::class, 'show']);
    Route::put('/pharmacien/commande/{id}/valider', [PharmacienCommandeController::class, 'validerCommande']);
    Route::put('/pharmacien/commande/{id}/refuser', [PharmacienCommandeController::class, 'refuserCommande']);
    Route::post('/pharmacien/commande/{id}/proposer', [PharmacienCommandeController::class, 'proposerMedicaments']);
    Route::put('/pharmacien/ordonnance/{id}/verifier', [PharmacienCommandeController::class, 'verifierOrdonnance']);
    Route::put('/pharmacien/medicaments/{id}/stock', [PharmacienCommandeController::class, 'mettreAJourStock']);
    Route::get('/pharmacien/ordonnance/{id}/download', [PharmacienCommandeController::class, 'downloadOrdonnance']);
    
    // Livreurs
    Route::get('/pharmacien/livreurs', [PharmacienCommandeController::class, 'livreursDisponibles']);
    
    // Gestion des médicaments
    Route::get('/pharmacien/medicaments', [PharmacienMedicamentController::class, 'index']);
    Route::post('/pharmacien/medicaments', [PharmacienMedicamentController::class, 'store']);
    Route::put('/pharmacien/medicaments/{id}', [PharmacienMedicamentController::class, 'update']);
    Route::delete('/pharmacien/medicaments/{id}', [PharmacienMedicamentController::class, 'destroy']);
});

// ==================== API POUR CLIENT (Web) ====================
// Ces routes doivent être en dehors du middleware auth:sanctum car le client utilise session
Route::post('/client/commande/{id}/accepter', [PharmacienCommandeController::class, 'accepterProposition']);
Route::post('/client/commande/{id}/refuser', [PharmacienCommandeController::class, 'refuserProposition']);

// ==================== API LIVREUR (Mobile Java) ====================
Route::post('/livreur/login', [LivreurAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/livreur/logout', [LivreurAuthController::class, 'logout']);
    Route::get('/livreur/profil', [LivreurAuthController::class, 'profil']);
    Route::put('/livreur/profil', [LivreurProfilController::class, 'update']);
    Route::get('/livreur/livraisons', [LivreurLivraisonController::class, 'consulterCommandesAttribuees']);
    Route::put('/livreur/livraison/{id}/statut', [LivreurLivraisonController::class, 'mettreAJourStatutLivraison']);
});