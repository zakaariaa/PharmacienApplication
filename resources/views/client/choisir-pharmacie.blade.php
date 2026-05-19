<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Choisir une pharmacie</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .pharmacy-card { transition: all 0.3s ease; }
        .pharmacy-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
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
                    <a href="{{ route('client.commandes') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-shopping-cart w-5"></i> <span class="ml-3">Mes commandes</span>
                    </a>
                    <a href="{{ route('client.nouvelle-commande') }}" class="nav-link block px-6 py-3 bg-white/10 border-l-4 border-green-400">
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
            <div class="bg-white shadow-sm border-b">
                <div class="px-8 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-store text-green-600 mr-2"></i> Choisissez votre pharmacie
                    </h2>
                    <p class="text-gray-600 mt-1">Sélectionnez la pharmacie qui va traiter votre commande</p>
                </div>
            </div>

            <!-- Barre de recherche -->
            <div class="px-8 py-4 bg-gray-50 border-b">
                <form method="GET" action="{{ route('client.nouvelle-commande') }}" class="max-w-md">
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ $search ?? '' }}" 
                               placeholder=" Rechercher par nom, adresse ou pharmacien..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
                        @if(!empty($search))
                            <a href="{{ route('client.nouvelle-commande') }}" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 bg-white px-2 py-1 rounded">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
                @if(!empty($search))
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-chart-line mr-1"></i> 
                        {{ $pharmacies->count() }} résultat(s) pour "{{ $search }}"
                    </p>
                @endif
            </div>

            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($pharmacies as $pharmacie)
                    <div class="pharmacy-card bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-store text-green-600 text-xl"></i>
                                </div>
                                @if($pharmacie->statut_pharmacie == 'ouvert')
                                    <span class="px-2 py-1 bg-green-100 text-green-600 text-xs rounded-full">
                                        <i class="fas fa-circle text-xs mr-1"></i> Ouverte
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-600 text-xs rounded-full">
                                        <i class="fas fa-circle text-xs mr-1"></i> Fermée
                                    </span>
                                @endif
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $pharmacie->nom_pharmacie }}</h3>
                            
                            <p class="text-gray-600 text-sm mb-2">
                                <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                                {{ $pharmacie->pharmacien->adresse ?? 'Adresse non renseignée' }}
                            </p>
                            
                            <p class="text-gray-600 text-sm mb-4">
                                <i class="fas fa-phone text-green-600 mr-2"></i>
                                {{ $pharmacie->pharmacien->tel ?? 'Téléphone non renseigné' }}
                            </p>
                            
                            @if($pharmacie->statut_pharmacie == 'ouvert')
                                <a href="{{ route('client.choisir-type', $pharmacie->id) }}" 
                                   class="btn-primary text-white px-4 py-2 rounded-lg block text-center">
                                    <i class="fas fa-arrow-right"></i> Commander ici
                                </a>
                            @else
                                <button disabled class="bg-gray-300 text-gray-500 px-4 py-2 rounded-lg block text-center cursor-not-allowed">
                                    <i class="fas fa-clock"></i> Fermée actuellement
                                </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-store-slash text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">
                            @if(!empty($search))
                                Aucune pharmacie trouvée pour "<strong>{{ $search }}</strong>"
                            @else
                                Aucune pharmacie disponible pour le moment
                            @endif
                        </p>
                        @if(!empty($search))
                            <a href="{{ route('client.nouvelle-commande') }}" class="text-green-600 hover:text-green-700 mt-4 inline-block">
                                <i class="fas fa-arrow-left mr-1"></i> Voir toutes les pharmacies
                            </a>
                        @endif
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>