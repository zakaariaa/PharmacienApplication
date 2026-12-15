{{-- resources/views/client/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MEDICONNECTzakaria - Tableau de bord test</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #065f46 0%, #064e3b 100%);
        }
        
        .sidebar-item {
            transition: all 0.3s ease;
        }
        
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 3px solid #10b981;
        }
        
        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-en_attente { background: #fef3c7; color: #d97706; }
        .status-en_cours { background: #dbeafe; color: #2563eb; }
        .status-validee { background: #d1fae5; color: #059669; }
        .status-en_livraison { background: #ede9fe; color: #7c3aed; }
        .status-livree { background: #d1fae5; color: #059669; }
        .status-refusee { background: #fee2e2; color: #dc2626; }
        
        .table-row:hover {
            background: #f9fafb;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar w-72 text-white flex flex-col shadow-2xl">
            <!-- Logo -->
            <div class="p-6 border-b border-white/20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hand-holding-medical text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">MEDICONNECT</h1>
                        <p class="text-xs opacity-80">Espace Client</p>
                    </div>
                </div>
            </div>
            
            <!-- User Info -->
            <div class="px-6 py-6 border-b border-white/20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-lg"></i>
                    </div>
                    <div>
                        <p class="font-semibold">{{ $user->prenom ?? $user->name }}</p>
                        <p class="text-xs opacity-80">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('client.dashboard') }}" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('client.commandes') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Mes commandes</span>
                </a>
                <a href="{{ route('client.nouvelle-commande') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span>Nouvelle commande</span>
                </a>
                <a href="{{ route('client.commandes') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-truck w-5"></i>
                    <span>Suivi livraison</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-user-cog w-5"></i>
                    <span>Mon profil</span>
                </a>
            </nav>
            
            <!-- Logout -->
            <div class="p-6 border-t border-white/20">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-lg transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b sticky top-0 z-10">
                <div class="px-8 py-5">
                    <h2 class="text-2xl font-bold text-gray-800">
                        Tableau de bord
                    </h2>
                </div>
            </header>

            <div class="px-8 py-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Total commandes -->
                    <div class="stat-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total commandes</p>
                                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_commandes'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-emerald-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Commandes livrées -->
                    <div class="stat-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Commandes livrées</p>
                                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['commandes_livrees'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- En cours -->
                    <div class="stat-card bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">En cours</p>
                                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['commandes_en_cours'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-spinner fa-spin text-yellow-500 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dernières commandes -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-history text-emerald-600"></i> Dernières commandes
                        </h3>
                        <a href="{{ route('client.commandes') }}" class="text-sm text-emerald-600 hover:text-emerald-700">
                            Voir tout <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-sm text-gray-600">
                                    <th class="px-6 py-3 font-semibold">N° Commande</th>
                                    <th class="px-6 py-3 font-semibold">Date</th>
                                    <th class="px-6 py-3 font-semibold">Pharmacie</th>
                                    <th class="px-6 py-3 font-semibold">Montant</th>
                                    <th class="px-6 py-3 font-semibold">Statut</th>
                                    <th class="px-6 py-3 font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($dernieres_commandes as $commande)
                                <tr class="table-row transition">
                                    <td class="px-6 py-3 text-sm font-medium text-gray-800">#{{ $commande->id }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $commande->created_at->format('d/m/Y') }}</td>
                                    <td class="px-6 py-3 text-sm text-gray-600">{{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}</td>
                                    <td class="px-6 py-3 text-sm font-semibold text-gray-800">
                                        {{ number_format($commande->ligneMedicaments->sum('prix_total') ?? 0, 2) }} MAD
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="status-badge status-{{ $commande->statut }}">
                                            @switch($commande->statut)
                                                @case('en_attente') En attente @break
                                                @case('en_cours') En cours @break
                                                @case('validee') Validée @break
                                                @case('en_livraison') En livraison @break
                                                @case('livree') Livrée @break
                                                @case('refusee') Refusée @break
                                                @default {{ $commande->statut }}
                                            @endswitch
                                        </span>
                                    </td>
                                    <td class="px-6 py-3">
                                        <a href="{{ route('client.suivi-commande', $commande->id) }}" class="text-emerald-600 hover:text-emerald-700">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        <i class="fas fa-inbox text-5xl mb-3 block text-gray-300"></i>
                                        <p>Aucune commande pour le moment</p>
                                        <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-4 py-2 rounded-lg inline-block mt-3">
                                            <i class="fas fa-plus"></i> Passer une commande
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>