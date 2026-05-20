<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Suivi livraison #{{ $commande->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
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
        .timeline-item { position: relative; padding-left: 2rem; padding-bottom: 2rem; }
        .timeline-item::before { content: ''; position: absolute; left: 0; top: 0; width: 2px; height: 100%; background: #e5e7eb; }
        .timeline-item:last-child::before { display: none; }
        .timeline-dot { position: absolute; left: -0.4rem; top: 0; width: 1rem; height: 1rem; border-radius: 50%; background: #d1d5db; border: 2px solid white; }
        .timeline-dot.completed { background: #0bbc69; }
        .timeline-dot.active { background: #0bbc69; box-shadow: 0 0 0 3px rgba(11, 188, 105, 0.3); animation: pulse 1.5s infinite; }
        .timeline-dot.pending { background: #fbbf24; }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(11, 188, 105, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(11, 188, 105, 0); }
            100% { box-shadow: 0 0 0 0 rgba(11, 188, 105, 0); }
        }
        .map-placeholder { background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); }
        .refresh-btn { transition: transform 0.3s ease; }
        .refresh-btn:hover { transform: rotate(180deg); }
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
                    <a href="{{ route('client.nouvelle-commande') }}" class="nav-link block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-plus-circle w-5"></i> <span class="ml-3">Nouvelle commande</span>
                    </a>
                    <a href="{{ route('client.suivi-livraison', $commande->id) }}" class="nav-link block px-6 py-3 bg-white/10 border-l-4 border-green-400">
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
            <div class="bg-white shadow-sm border-b">
                <div class="px-8 py-4">
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <a href="{{ route('client.commandes') }}" class="hover:text-green-600">Mes commandes</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('client.suivi-commande', $commande->id) }}" class="hover:text-green-600">Détail commande</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Suivi livraison</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-truck text-green-600 mr-2"></i> Suivi de livraison
                        </h2>
                        <button onclick="location.reload()" class="refresh-btn text-gray-400 hover:text-green-600 transition">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <p class="text-gray-600 mt-1">Commandé le {{ $commande->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="max-w-4xl mx-auto">
                    <!-- Statut principal -->
                    <div class="bg-white rounded-xl shadow-sm p-6 mb-6 text-center">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full 
                            @if($commande->statut == 'livree') bg-green-100
                            @elseif($commande->statut == 'en_livraison') bg-blue-100
                            @elseif($commande->statut == 'validee') bg-yellow-100
                            @else bg-gray-100 @endif mb-4">
                            <i class="fas 
                                @if($commande->statut == 'livree') fa-check-circle text-green-600 text-3xl
                                @elseif($commande->statut == 'en_livraison') fa-truck text-blue-600 text-3xl
                                @elseif($commande->statut == 'validee') fa-hourglass-half text-yellow-600 text-3xl
                                @else fa-clock text-gray-600 text-3xl @endif">
                            </i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            @switch($commande->statut)
                                @case('en_attente') Commande en attente de validation @break
                                @case('validee') Commande validée - Préparation en cours @break
                                @case('en_livraison') Commande en cours de livraison @break
                                @case('livree') Commande livrée avec succès 🎉 @break
                                @case('refusee') Commande refusée @break
                                @default {{ $commande->statut }}
                            @endswitch
                        </h3>
                        <p class="text-gray-500">
                            @if($commande->statut == 'en_attente')
                                Le pharmacien va bientôt traiter votre commande
                            @elseif($commande->statut == 'validee')
                                Votre commande est en cours de préparation
                            @elseif($commande->statut == 'en_livraison')
                                Un livreur est en route vers vous
                            @elseif($commande->statut == 'livree')
                                Merci de votre confiance ! À bientôt sur PharmaConnect
                            @endif
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Timeline livraison -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-road text-green-600 mr-2"></i> Parcours de livraison
                            </h3>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if(in_array($commande->statut, ['en_attente', 'validee', 'en_livraison', 'livree'])) completed 
                                        @elseif($commande->statut == 'en_attente') active
                                        @else pending @endif">
                                    </div>
                                    <div>
                                        <p class="font-semibold">Commande enregistrée</p>
                                        <p class="text-xs text-gray-500">{{ $commande->created_at->format('d/m/Y H:i') }}</p>
                                        <p class="text-sm text-gray-600 mt-1">Votre commande a été bien reçue</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if(in_array($commande->statut, ['validee', 'en_livraison', 'livree'])) completed 
                                        @elseif($commande->statut == 'validee') active
                                        @else pending @endif">
                                    </div>
                                    <div>
                                        <p class="font-semibold">Validation du pharmacien</p>
                                        <p class="text-xs text-gray-500">
                                            @if(in_array($commande->statut, ['validee', 'en_livraison', 'livree']))
                                                Validée le {{ $commande->updated_at->format('d/m/Y H:i') }}
                                            @else
                                                En attente de validation
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">Le pharmacien a validé votre commande</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if(in_array($commande->statut, ['en_livraison', 'livree'])) completed 
                                        @elseif($commande->statut == 'en_livraison') active
                                        @else pending @endif">
                                    </div>
                                    <div>
                                        <p class="font-semibold">Préparation de la commande</p>
                                        <p class="text-xs text-gray-500">
                                            @if(in_array($commande->statut, ['en_livraison', 'livree']))
                                                Préparée
                                            @else
                                                En cours de préparation
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">Les médicaments sont préparés</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if($commande->statut == 'livree') completed 
                                        @elseif($commande->statut == 'en_livraison') active
                                        @else pending @endif">
                                    </div>
                                    <div>
                                        <p class="font-semibold">En cours de livraison</p>
                                        <p class="text-xs text-gray-500">
                                            @if($commande->statut == 'livree')
                                                Livrée
                                            @elseif($commande->statut == 'en_livraison')
                                                En chemin
                                            @else
                                                En attente
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">Un livreur a pris en charge votre commande</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if($commande->statut == 'livree') completed 
                                        @else pending @endif">
                                    </div>
                                    <div>
                                        <p class="font-semibold">Livraison effectuée</p>
                                        <p class="text-xs text-gray-500">
                                            @if($commande->statut == 'livree')
                                                {{ $commande->updated_at->format('d/m/Y H:i') }}
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">Commande livrée avec succès</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations livraison -->
                        <div class="space-y-6">
                            <!-- Adresse de livraison -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-map-marker-alt text-green-600 mr-2"></i> Adresse de livraison
                                </h3>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-home text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">Adresse principale</p>
                                        <p class="text-gray-600">{{ $user->adresse ?? 'Adresse non renseignée' }}</p>
                                        <p class="text-sm text-gray-500 mt-1">{{ $user->tel ?? '' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Pharmacie source -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-store text-green-600 mr-2"></i> Pharmacie expéditrice
                                </h3>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-store text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $commande->pharmacien->nom_pharmacie ?? 'Pharmacie' }}</p>
                                        <p class="text-gray-600 text-sm">{{ $commande->pharmacien->adresse ?? '' }}</p>
                                        <p class="text-gray-500 text-sm">{{ $commande->pharmacien->telephone ?? '' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Carte (simulation) -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-map text-green-600 mr-2"></i> Localisation
                                </h3>
                                <div class="map-placeholder rounded-lg p-8 text-center">
                                    <i class="fas fa-map-marked-alt text-4xl text-green-600 mb-3"></i>
                                    <p class="text-gray-600">La carte de suivi sera disponible bientôt</p>
                                    <p class="text-sm text-gray-500">Vous recevrez une notification à l'arrivée du livreur</p>
                                </div>
                            </div>

                            <!-- Détails commande -->
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-receipt text-green-600 mr-2"></i> Résumé commande
                                </h3>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">N° commande</span>
                                        <span class="font-semibold">#{{ $commande->id }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Nombre d'articles</span>
                                        <span class="font-semibold">{{ $commande->ligneMedicaments->sum('quantite') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Total</span>
                                        <span class="font-bold text-green-600">{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Paiement</span>
                                        <span class="font-semibold">À la livraison</span>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t">
                                    <a href="{{ route('client.suivi-commande', $commande->id) }}" 
                                       class="text-green-600 hover:text-green-700 text-sm">
                                        <i class="fas fa-eye"></i> Voir le détail des articles
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons action -->
                    <div class="flex gap-4 mt-6">
                        <a href="{{ route('client.suivi-commande', $commande->id) }}" 
                           class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-arrow-left"></i> Retour au détail
                        </a>
                        <a href="{{ route('client.commandes') }}" 
                           class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-list"></i> Toutes mes commandes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh toutes les 30 secondes si la commande n'est pas livrée
        @if(!in_array($commande->statut, ['livree', 'refusee']))
            setTimeout(function() {
                location.reload();
            }, 30000);
        @endif
    </script>
</body>
</html>