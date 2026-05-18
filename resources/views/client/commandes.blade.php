<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Mes commandes</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .status { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-en_attente { background: #fef3c7; color: #d97706; }
        .status-validee { background: #d1fae5; color: #059669; }
        .status-en_livraison { background: #dbeafe; color: #2563eb; }
        .status-livree { background: #d1fae5; color: #059669; }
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
                                <p class="font-semibold">{{ $user->prenom }} {{ $user->name }}</p>
                                <p class="text-xs opacity-80">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <nav class="space-y-1">
                    <a href="{{ route('client.dashboard') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-home w-5"></i> <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('client.commandes') }}" class="nav-link block px-6 py-3 bg-white/10 border-l-4 border-green-400">
                        <i class="fas fa-shopping-cart w-5"></i> <span class="ml-3">Mes commandes</span>
                    </a>
                    <a href="{{ route('client.nouvelle-commande') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-plus-circle w-5"></i> <span class="ml-3">Nouvelle commande</span>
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
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-shopping-cart text-green-600 mr-2"></i> Mes commandes
                    </h2>
                    <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-plus"></i> Nouvelle commande
                    </a>
                </div>
            </div>

            <!-- Liste des commandes -->
            <div class="px-8 py-6">
                @if($commandes->isEmpty())
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Aucune commande</h3>
                        <p class="text-gray-500 mb-6">Vous n'avez pas encore passé de commande.</p>
                        <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-6 py-3 rounded-lg inline-flex items-center gap-2">
                            <i class="fas fa-plus"></i> Passer ma première commande
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($commandes as $commande)
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <span class="text-sm text-gray-500">N° commande</span>
                                        <h3 class="text-lg font-bold text-gray-800">#{{ $commande->id }}</h3>
                                    </div>
                                    <div class="text-right">
                                        <span class="status status-{{ $commande->statut }}">
                                            @switch($commande->statut)
                                                @case('en_attente') En attente @break
                                                @case('validee') Validée @break
                                                @case('en_livraison') En livraison @break
                                                @case('livree') Livrée @break
                                                @case('refusee') Refusée @break
                                                @default {{ $commande->statut }}
                                            @endswitch
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm">
                                    <div>
                                        <p class="text-gray-500">Date</p>
                                        <p class="font-medium">{{ $commande->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Pharmacie</p>
                                        <p class="font-medium">{{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Type</p>
                                        <p class="font-medium">
                                            @switch($commande->type_commande)
                                                @case('ordonnance')  Ordonnance @break
                                                @case('selection')  Sélection @break
                                                @case('symptomes')  Symptômes @break
                                                @default {{ $commande->type_commande }}
                                            @endswitch
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Total</p>
                                        <p class="font-bold text-green-600">
                                            {{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex justify-end">
                                    <a href="{{ route('client.suivi-commande', $commande->id) }}" 
                                       class="text-green-600 hover:text-green-700 font-medium inline-flex items-center gap-2">
                                        <i class="fas fa-eye"></i> Voir le détail
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>