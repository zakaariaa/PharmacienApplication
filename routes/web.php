<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\CommandeController;
use Illuminate\Support\Facades\Route;

// ==================== ACCUEIL ====================
Route::get('/', function () {
    return redirect()->route('login');
});

// ==================== AUTHENTIFICATION ====================
Route::get('/login', function () {
    return view('auth.auth');
})->name('login');

Route::get('/register', function () {
    return view('auth.auth');
})->name('register');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.submit');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.submit');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// ==================== MOT DE PASSE OUBLIÉ ====================
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');

// ==================== ROUTES CLIENT ====================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('client.dashboard');
    
    // ==================== GESTION DES COMMANDES ====================
    // Liste des commandes
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('client.commandes');
    
    // Détail d'une commande (suivi)
    Route::get('/commande/{id}', [CommandeController::class, 'show'])->name('client.suivi-commande');
    
    // ==================== NOUVELLE COMMANDE (FLUX COMPLET) ====================
    // Étape 1 : Choisir la pharmacie
    Route::get('/nouvelle-commande', [CommandeController::class, 'choisirPharmacie'])->name('client.nouvelle-commande');
    
    // Étape 2 : Choisir le type de commande (après sélection de la pharmacie)
    Route::get('/commande/pharmacie/{id}/type', [CommandeController::class, 'choisirType'])->name('client.choisir-type');

    Route::post('/commande/{id}/accepter-proposition', [CommandeController::class, 'accepterProposition'])->name('client.accepter.proposition');
Route::post('/commande/{id}/refuser-proposition', [CommandeController::class, 'refuserProposition'])->name('client.refuser.proposition');
    
    // ==================== FORMULAIRES PAR TYPE DE COMMANDE ====================
    // Type 1 : Commande par ordonnance (upload fichier)
    Route::get('/commande/pharmacie/{id}/ordonnance', [CommandeController::class, 'formOrdonnance'])->name('client.commande.ordonnance.form');
    Route::post('/commande/ordonnance/store', [CommandeController::class, 'storeOrdonnance'])->name('client.commande.ordonnance.store');
    
    // Type 2 : Commande par sélection de médicaments
    Route::get('/commande/pharmacie/{id}/selection', [CommandeController::class, 'formSelection'])->name('client.commande.selection.form');
    Route::post('/commande/selection/store', [CommandeController::class, 'storeSelection'])->name('client.commande.selection.store');
    
    // Type 3 : Commande par symptômes
    Route::get('/commande/pharmacie/{id}/symptomes', [CommandeController::class, 'formSymptomes'])->name('client.commande.symptomes.form');
    Route::post('/commande/symptomes/store', [CommandeController::class, 'storeSymptomes'])->name('client.commande.symptomes.store');
    
    // ==================== PROFIL ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Dans le groupe middleware auth
    Route::get('/suivi-livraison/{id}', [CommandeController::class, 'suiviLivraison'])->name('client.suivi-livraison');
    Route::post('/commande/{id}/accepter-proposition', [CommandeController::class, 'accepterProposition'])->name('client.accepter.proposition');
    Route::post('/commande/{id}/refuser-proposition', [CommandeController::class, 'refuserProposition'])->name('client.refuser.proposition');
});