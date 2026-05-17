{{-- resources/views/client/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Mon espace client</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .stat-card { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .status { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-en-attente { background: #fef3c7; color: #d97706; }
        .status-validee { background: #d1fae5; color: #059669; }
        .status-livree { background: #dbeafe; color: #2563eb; }
        .status-refusee { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body class="antialiased">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-72 text-white flex flex-col shadow-xl">
            <div class="p-6 border-b border-white/20">
                <div class="flex items-center gap-3">
                    <i class="fas fa-hand-holding-medical text-3xl"></i>
                    <div>
                        <h1 class="text-xl font-bold">PharmaConnect</h1>
                        <p class="text-xs opacity-80">Espace Client</p>
                    </div>
                </div>
            </div>
            
            <div class="flex-1 py-6">
                <div class="px-6 pb-4">
                    <div class="bg-white/10 rounded-lg p-4 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div>
                                <p class="font-semibold">{{ $user->prenom }} {{ $user->nom }}</p>
                                <p class="text-xs opacity-80">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <nav class="space-y-1">
                    <a href="{{ route('client.dashboard') }}" class="nav-link block px-6 py-3 bg-white/10 border-l-4 border-green-400">
                        <i class="fas fa-home w-5"></i> <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('client.commandes') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-shopping-cart w-5"></i> <span class="ml-3">Mes commandes</span>
                    </a>
                    <a href="{{ route('client.nouvelle-commande') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-plus-circle w-5"></i> <span class="ml-3">Nouvelle commande</span>
                    </a>
                    <a href="#" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-truck w-5"></i> <span class="ml-3">Suivi livraison</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-user-cog w-5"></i> <span class="ml-3">Mon profil</span>
                    </a>
                </nav>
            </div>
            
            <div class="p-6 border-t border-white/20">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left hover:bg-white/10 px-3 py-2 rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i> <span class="ml-3">Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">Tableau de bord</h2>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-600">{{ now()->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="card bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm">Total commandes</p>
                                <p class="text-3xl font-bold mt-1">{{ $stats['total_commandes'] }}</p>
                            </div>
                            <i class="fas fa-shopping-cart text-4xl opacity-50"></i>
                        </div>
                    </div>
                    
                    <div class="card bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">Commandes livrées</p>
                                <p class="text-3xl font-bold mt-1">{{ $stats['commandes_livrees'] }}</p>
                            </div>
                            <i class="fas fa-check-circle text-4xl opacity-50"></i>
                        </div>
                    </div>
                    
                    <div class="card bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-yellow-100 text-sm">En cours</p>
                                <p class="text-3xl font-bold mt-1">{{ $stats['commandes_en_cours'] }}</p>
                            </div>
                            <i class="fas fa-spinner fa-spin text-4xl opacity-50"></i>
                        </div>
                    </div>
                </div>

                <!-- Dernières commandes -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gray-50">
                        <h3 class="font-semibold text-gray-800">
                            <i class="fas fa-history text-green-600 mr-2"></i> Dernières commandes
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-sm text-gray-600">
                                    <th class="px-6 py-3">N° Commande</th>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Pharmacie</th>
                                    <th class="px-6 py-3">Montant</th>
                                    <th class="px-6 py-3">Statut</th>
                                    <th class="px-6 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($commandes->take(5) as $commande)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-3 text-sm">#{{ $commande->id }}</td>
                                    <td class="px-6 py-3 text-sm">{{ $commande->created_at->format('d/m/Y') }}</td>
                                    <td class="px-6 py-3 text-sm">{{ $commande->pharmacien->nom_pharmacie ?? 'Pharmacie' }}</td>
                                    <td class="px-6 py-3 text-sm">{{ number_format($commande->total ?? 0, 2) }} MAD</td>
                                    <td class="px-6 py-3">
                                        <span class="status status-{{ $commande->statut }}">
                                            @if($commande->statut == 'en_attente') En attente
                                            @elseif($commande->statut == 'validee') Validée
                                            @elseif($commande->statut == 'livree') Livrée
                                            @elseif($commande->statut == 'refusee') Refusée
                                            @else {{ $commande->statut }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-3">
                                        <a href="{{ route('client.suivi-commande', $commande->id) }}" class="text-green-600 hover:text-green-700">
                                            <i class="fas fa-eye"></i> Suivre
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-2 block"></i>
                                        Aucune commande pour le moment
                                        <div class="mt-4">
                                            <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-4 py-2 rounded-lg inline-block">
                                                <i class="fas fa-plus"></i> Passer une commande
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>