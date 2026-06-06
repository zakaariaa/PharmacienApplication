<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Détail commande #{{ $commande->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .btn-outline { border: 2px solid #0bbc69; color: #0bbc69; }
        .btn-outline:hover { background: #0bbc69; color: white; }
        .status { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status-en_attente { background: #fef3c7; color: #d97706; }
        .status-validee { background: #d1fae5; color: #059669; }
        .status-en_livraison { background: #dbeafe; color: #2563eb; }
        .status-livree { background: #d1fae5; color: #059669; }
        .status-refusee { background: #fee2e2; color: #dc2626; }
        .info-card { transition: all 0.3s ease; }
        .info-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
        .progress-step { position: relative; flex: 1; text-align: center; }
        .progress-step:not(:last-child):before { content: ''; position: absolute; top: 20px; left: 50%; width: 100%; height: 3px; background: #e5e7eb; z-index: 0; }
        .progress-step.completed:before { background: #0bbc69; }
        .progress-dot { position: relative; z-index: 1; width: 40px; height: 40px; margin: 0 auto; background: white; border: 3px solid #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
        .progress-step.completed .progress-dot { border-color: #0bbc69; background: #0bbc69; color: white; }
        .progress-step.active .progress-dot { border-color: #0bbc69; background: white; color: #0bbc69; box-shadow: 0 0 0 3px rgba(11, 188, 105, 0.2); }
        .proposition-card { background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%); }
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
            <div class="bg-white shadow-sm border-b">
                <div class="px-8 py-4">
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <a href="{{ route('client.commandes') }}" class="hover:text-green-600">Mes commandes</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Détail commande #{{ $commande->id }}</span>
                    </div>
                    <div class="flex justify-between items-center flex-wrap gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                <i class="fas fa-file-invoice text-green-600 mr-2"></i> Détail de la commande
                            </h2>
                            <p class="text-gray-500 text-sm mt-1">Commandé le {{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="flex gap-3">
                            <span class="status status-{{ $commande->statut }}">
                                @switch($commande->statut)
                                    @case('en_attente') <i class="fas fa-clock mr-1"></i> En attente @break
                                    @case('validee') <i class="fas fa-check-circle mr-1"></i> Validée @break
                                    @case('en_livraison') <i class="fas fa-truck mr-1"></i> En livraison @break
                                    @case('livree') <i class="fas fa-check-double mr-1"></i> Livrée @break
                                    @case('refusee') <i class="fas fa-times-circle mr-1"></i> Refusée @break
                                    @default {{ $commande->statut }}
                                @endswitch
                            </span>
                            @if($commande->statut != 'refusee' && $commande->statut != 'livree')
                                <a href="{{ route('client.suivi-livraison', $commande->id) }}" 
                                   class="btn-primary text-white px-4 py-1 rounded-lg text-sm">
                                    <i class="fas fa-truck"></i> Suivre ma livraison
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-8 py-6">
                <!-- Barre de progression -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <div class="flex justify-between">
                        <div class="progress-step {{ in_array($commande->statut, ['en_attente', 'validee', 'en_livraison', 'livree']) ? 'completed' : ($commande->statut == 'en_attente' ? 'active' : '') }}">
                            <div class="progress-dot">
                                <i class="fas fa-receipt text-sm"></i>
                            </div>
                            <p class="text-sm mt-2 font-medium">Commandée</p>
                        </div>
                        <div class="progress-step {{ in_array($commande->statut, ['validee', 'en_livraison', 'livree']) ? 'completed' : ($commande->statut == 'validee' ? 'active' : '') }}">
                            <div class="progress-dot">
                                <i class="fas fa-check-circle text-sm"></i>
                            </div>
                            <p class="text-sm mt-2 font-medium">Validée</p>
                        </div>
                        <div class="progress-step {{ in_array($commande->statut, ['en_livraison', 'livree']) ? 'completed' : ($commande->statut == 'en_livraison' ? 'active' : '') }}">
                            <div class="progress-dot">
                                <i class="fas fa-box-open text-sm"></i>
                            </div>
                            <p class="text-sm mt-2 font-medium">Préparée</p>
                        </div>
                        <div class="progress-step {{ in_array($commande->statut, ['en_livraison', 'livree']) ? 'completed' : ($commande->statut == 'en_livraison' ? 'active' : '') }}">
                            <div class="progress-dot">
                                <i class="fas fa-truck text-sm"></i>
                            </div>
                            <p class="text-sm mt-2 font-medium">En livraison</p>
                        </div>
                        <div class="progress-step {{ $commande->statut == 'livree' ? 'completed' : '' }}">
                            <div class="progress-dot">
                                <i class="fas fa-home text-sm"></i>
                            </div>
                            <p class="text-sm mt-2 font-medium">Livrée</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Colonne gauche - Infos commande -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Infos générales -->
                        <div class="bg-white rounded-xl shadow-sm p-6 info-card">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-info-circle text-green-600 mr-2"></i> Informations générales
                            </h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-500 text-sm">N° commande</p>
                                    <p class="font-semibold text-lg">#{{ $commande->id }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Date de commande</p>
                                    <p class="font-semibold">{{ $commande->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Type de commande</p>
                                    <p class="font-semibold">
                                        @switch($commande->type_commande)
                                            @case('ordonnance') <i class="fas fa-file-prescription text-blue-600 mr-1"></i> Ordonnance @break
                                            @case('selection') <i class="fas fa-pills text-green-600 mr-1"></i> Sélection @break
                                            @case('symptomes') <i class="fas fa-stethoscope text-purple-600 mr-1"></i> Symptômes @break
                                            @default {{ $commande->type_commande }}
                                        @endswitch
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Méthode de paiement</p>
                                    <p class="font-semibold"><i class="fas fa-money-bill-wave text-green-600 mr-1"></i> Paiement à la livraison</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pharmacie -->
                        <div class="bg-white rounded-xl shadow-sm p-6 info-card">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-store text-green-600 mr-2"></i> Pharmacie
                            </h3>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-store text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-lg">{{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}</p>
                                    <p class="text-gray-500 text-sm mt-1">
                                        <i class="fas fa-map-marker-alt mr-1"></i> {{ $commande->pharmacien->user->adresse ?? 'Adresse non renseignée' }}
                                    </p>
                                    <p class="text-gray-500 text-sm">
                                        <i class="fas fa-phone mr-1"></i> {{ $commande->pharmacien->user->tel ?? 'Téléphone non renseigné' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Liste des médicaments -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-pills text-green-600 mr-2"></i> Médicaments commandés
                            </h3>
                            @if($commande->ligneMedicaments->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full">
                                        <thead class="bg-gray-50">
                                            <tr class="text-left text-sm text-gray-600">
                                                <th class="px-4 py-3 rounded-l-lg">Médicament</th>
                                                <th class="px-4 py-3">Quantité</th>
                                                <th class="px-4 py-3">Prix unitaire</th>
                                                <th class="px-4 py-3 rounded-r-lg">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @foreach($commande->ligneMedicaments as $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3">
                                                    <div>
                                                        <p class="font-medium text-gray-800">{{ $item->medicament->nom }}</p>
                                                        @if($item->medicament->necessite_ordonnance)
                                                            <span class="text-xs text-red-600"><i class="fas fa-prescription"></i> Ordonnance requise</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">{{ $item->quantite }}</td>
                                                <td class="px-4 py-3">{{ number_format($item->prix_total / $item->quantite, 2) }} MAD</td>
                                                <td class="px-4 py-3 font-semibold text-green-600">{{ number_format($item->prix_total, 2) }} MAD</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-gray-50">
                                             <tr>
                                                <td colspan="3" class="px-4 py-3 text-right font-bold">Total</td>
                                                <td class="px-4 py-3 text-xl font-bold text-green-600">
                                                    {{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD
                                                </td>
                                             </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-hourglass-half text-4xl text-gray-300 mb-3"></i>
                                    <p class="text-gray-500">En attente de validation du pharmacien</p>
                                    <p class="text-sm text-gray-400 mt-1">Le pharmacien va vous proposer des médicaments adaptés</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="space-y-6">
                        <!-- Résumé -->
                        <div class="bg-white rounded-xl shadow-sm p-6 info-card">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-chart-line text-green-600 mr-2"></i> Résumé
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Sous-total</span>
                                    <span>{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Frais de livraison</span>
                                    <span class="text-green-600">Gratuit</span>
                                </div>
                                <div class="border-t pt-3 mt-2">
                                    <div class="flex justify-between">
                                        <span class="font-bold text-gray-800">Total</span>
                                        <span class="text-xl font-bold text-green-600">{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Adresse de livraison -->
                        <div class="bg-white rounded-xl shadow-sm p-6 info-card">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-map-marker-alt text-green-600 mr-2"></i> Adresse de livraison
                            </h3>
                            <div class="flex items-start gap-3">
                                <i class="fas fa-home text-gray-400 mt-1"></i>
                                <div>
                                    <p class="text-gray-700">{{ $user->adresse ?? 'Adresse non renseignée' }}</p>
                                    <p class="text-sm text-gray-500 mt-1">Tél: {{ $user->tel ?? 'Non renseigné' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Ordonnance (si disponible) -->
                        @if($commande->ordonnance)
                        <div class="bg-white rounded-xl shadow-sm p-6 info-card">
                            <h3 class="font-bold text-lg text-gray-800 mb-4">
                                <i class="fas fa-file-prescription text-green-600 mr-2"></i> Ordonnance
                            </h3>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-file-pdf text-red-500 text-3xl"></i>
                                <div>
                                    <p class="text-sm text-gray-600">Fichier téléchargé le {{ $commande->ordonnance->date_telechargement->format('d/m/Y') }}</p>
                                    <a href="{{ asset('storage/' . $commande->ordonnance->fichier) }}" target="_blank" 
                                       class="text-green-600 hover:text-green-700 text-sm">
                                        <i class="fas fa-download"></i> Voir l'ordonnance
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- === PROPOSITION DU PHARMACIEN (Commandes Symptômes) === -->
                        @if($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() > 0 && $commande->statut == 'en_attente')
                        <div class="proposition-card rounded-xl shadow-sm p-6">
                            <h3 class="font-bold text-lg text-purple-800 mb-4">
                                <i class="fas fa-prescription-bottle text-purple-600 mr-2"></i> Proposition du pharmacien
                            </h3>
                            <div class="space-y-3">
                                @foreach($commande->ligneMedicaments as $item)
                                <div class="flex justify-between items-center border-b border-purple-200 pb-2">
                                    <div>
                                        <p class="font-medium text-purple-900">{{ $item->medicament->nom }}</p>
                                        <p class="text-sm text-purple-600">Quantité: {{ $item->quantite }}</p>
                                    </div>
                                    <p class="font-bold text-purple-700">{{ number_format($item->prix_total, 2) }} MAD</p>
                                </div>
                                @endforeach
                                <div class="flex justify-between pt-2 border-t border-purple-300">
                                    <span class="font-bold text-purple-900">Total</span>
                                    <span class="font-bold text-purple-900">{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                                </div>
                            </div>
                            
                            <div class="flex gap-4 mt-6">
                                <form method="POST" action="{{ route('client.accepter.proposition', $commande->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                                        <i class="fas fa-check"></i> Accepter la proposition
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('client.refuser.proposition', $commande->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                                        <i class="fas fa-times"></i> Refuser la proposition
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif

                        <!-- === JUSTIFICATION DE REFUS DU PHARMACIEN === -->
                        @if($commande->statut == 'refusee' && $commande->justification_refus)
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-red-600 mt-1"></i>
                                <div>
                                    <p class="font-semibold text-red-800">Commande refusée</p>
                                    <p class="text-red-700 text-sm mt-1">
                                        <strong>Motif :</strong> {{ $commande->justification_refus }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Message pour commande symptômes (en attente de proposition) -->
                        @if($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() == 0 && $commande->statut == 'en_attente')
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                                <div class="text-sm text-blue-700">
                                    <p class="font-semibold">Votre demande a été envoyée</p>
                                    <p class="mt-1">Le pharmacien va analyser vos symptômes et vous proposera des médicaments adaptés sous 24h.</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Boutons action -->
                <div class="flex gap-4 mt-6">
                    <a href="{{ route('client.commandes') }}" 
                       class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left"></i> Retour à mes commandes
                    </a>
                    @if($commande->statut != 'refusee' && $commande->statut != 'livree')
                        <a href="{{ route('client.suivi-livraison', $commande->id) }}" 
                           class="flex-1 text-center btn-primary text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-truck"></i> Suivre ma livraison
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>