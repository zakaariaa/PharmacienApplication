<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_commandes' => 0,
            'commandes_livrees' => 0,
            'commandes_en_cours' => 0
        ];
        
        $commandes = collect();
        
        return view('dashboard', compact('user', 'stats', 'commandes'));
    }
}