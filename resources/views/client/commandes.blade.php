{{-- resources/views/client/commandes.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Mes commandes</title>
    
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
        .status-validee { background: #d1fae5; color: #059669; }
        .status-preparation { background: #dbeafe; color: #2563eb; }
        .status-livraison { background: #ede9fe; color: #7c3aed; }
        .status-livree { background: #d1fae5; color: #059669; }
        .status-refusee { background: #fee2e2; color: #dc2626; }
        
        .order-card {
            transition: all 0.3s ease;
        }
        
        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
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
                        <h1 class="text-xl font-bold">PharmaConnect</h1>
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
                <a href="{{ route('client.dashboard') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('client.commandes') }}" class="sidebar-item active flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Mes commandes</span>
                </a>
                <a href="{{ route('client.nouvelle-commande') }}" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span>Nouvelle commande</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-lg transition">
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
                <div class="px-8 py-5 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-shopping-cart text-emerald-600 mr-2"></i> Mes commandes
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">Suivez l'état de vos commandes</p>
                    </div>
                    <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-5 py-2.5 rounded-lg flex items-center gap-2 shadow-lg">
                        <i class="fas fa-plus"></i> Nouvelle commande
                    </a>
                </div>
            </header>

            <div class="px-8 py-6">
                @if($commandes->isEmpty())
                    <!-- Aucune commande -->
                    <div class="bg-white rounded-xl shadow-sm p-16 text-center">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-inbox text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Aucune commande</h3>
                        <p class="text-gray-500 mb-6">Vous n'avez pas encore passé de commande.</p>
                        <a href="{{ route('client.nouvelle-commande') }}" class="btn-primary text-white px-6 py-3 rounded-lg inline-flex items-center gap-2 shadow-lg">
                            <i class="fas fa-plus"></i> Passer ma première commande
                        </a>
                    </div>
                @else
                    <!-- Liste des commandes -->
                    <div class="space-y-4">
                        @foreach($commandes as $commande)
                        <div class="order-card bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                            <div class="p-6">
                                <!-- En-tête de la commande -->
                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 pb-4 border-b border-gray-100">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-receipt text-emerald-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs text-gray-500">N° commande</span>
                                            <h3 class="text-lg font-bold text-gray-800">#{{ $commande->id }}</h3>
                                        </div>
                                    </div>
                                    <div class="mt-3 md:mt-0">
                                        <span class="status-badge status-{{ $commande->statut }}">
                                            @switch($commande->statut)
                                                @case('en_attente') <i class="fas fa-clock mr-1"></i> En attente @break
                                                @case('validee') <i class="fas fa-check-circle mr-1"></i> Validée @break
                                                @case('preparation') <i class="fas fa-box mr-1"></i> Préparation @break
                                                @case('livraison') <i class="fas fa-truck mr-1"></i> En livraison @break
                                                @case('livree') <i class="fas fa-check-double mr-1"></i> Livrée @break
                                                @case('refusee') <i class="fas fa-times-circle mr-1"></i> Refusée @break
                                                @default {{ $commande->statut }}
                                            @endswitch
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Détails de la commande -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Date</p>
                                        <p class="font-medium text-gray-800 mt-1">
                                            <i class="far fa-calendar-alt text-gray-400 mr-1"></i>
                                            {{ $commande->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Pharmacie</p>
                                        <p class="font-medium text-gray-800 mt-1">
                                            <i class="fas fa-store text-gray-400 mr-1"></i>
                                            {{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Type de commande</p>
                                        <p class="font-medium text-gray-800 mt-1">
                                            @switch($commande->type_commande)
                                                @case('ordonnance') 
                                                    <i class="fas fa-file-pdf text-red-500 mr-1"></i> Ordonnance
                                                    @break
                                                @case('direct') 
                                                    <i class="fas fa-shopping-cart text-emerald-500 mr-1"></i> Sélection directe
                                                    @break
                                                @case('symptomes') 
                                                    <i class="fas fa-stethoscope text-blue-500 mr-1"></i> Symptômes
                                                    @break
                                                @default {{ $commande->type_commande }}
                                            @endswitch
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Total</p>
                                        <p class="font-bold text-emerald-600 text-lg mt-1">
                                            {{ number_format($commande->ligneMedicaments->sum('prix_total') ?? 0, 2) }} MAD
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Bouton action -->
                                <div class="flex justify-end pt-3 border-t border-gray-100">
                                    <a href="{{ route('client.suivi-commande', $commande->id) }}" 
                                       class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-medium transition">
                                        <i class="fas fa-eye"></i> Voir le détail
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    @if(method_exists($commandes, 'links'))
                        <div class="mt-6">
                            {{ $commandes->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </main>
    </div>
</body>
</html>