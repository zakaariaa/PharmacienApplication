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
    
    // Commandes
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('client.commandes');
    Route::get('/commande/{id}', [CommandeController::class, 'show'])->name('client.suivi-commande');
    Route::get('/nouvelle-commande', [CommandeController::class, 'create'])->name('client.nouvelle-commande');
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});