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
        .nav-link { transition: all 0.2s; }
        .nav-link:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); transition: all 0.2s; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 20px -5px rgba(11,188,105,0.4); }
        .info-card { transition: all 0.3s ease; }
        .info-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.08); }

        /* Statut badges */
        .status { padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
        .status-en_attente  { background: #fef3c7; color: #d97706; }
        .status-validee     { background: #d1fae5; color: #059669; }
        .status-en_livraison{ background: #dbeafe; color: #2563eb; }
        .status-livree      { background: #d1fae5; color: #059669; }
        .status-refusee     { background: #fee2e2; color: #dc2626; }

        /* Progress bar */
        .progress-step { position: relative; flex: 1; text-align: center; }
        .progress-step:not(:last-child)::before {
            content: ''; position: absolute; top: 19px; left: 50%;
            width: 100%; height: 3px; background: #e5e7eb; z-index: 0;
        }
        .progress-step.completed::before { background: #0bbc69; }
        .progress-dot {
            position: relative; z-index: 1; width: 38px; height: 38px;
            margin: 0 auto; background: white; border: 3px solid #e5e7eb;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            transition: all 0.3s; font-size: 0.8rem;
        }
        .progress-step.completed .progress-dot { border-color: #0bbc69; background: #0bbc69; color: white; }
        .progress-step.active   .progress-dot { border-color: #0bbc69; background: white; color: #0bbc69; box-shadow: 0 0 0 3px rgba(11,188,105,0.2); }
        .progress-step.failed   .progress-dot { border-color: #dc2626; background: #dc2626; color: white; }
        .progress-step p { font-size: 0.75rem; margin-top: 6px; font-weight: 500; color: #6b7280; }
        .progress-step.completed p, .progress-step.active p { color: #065f46; font-weight: 600; }
        .progress-step.failed p { color: #dc2626; font-weight: 600; }

        /* Proposition card */
        .proposition-card { background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%); }

        /* Alert cards */
        .alert-echec    { background: #fff7ed; border: 1px solid #fdba74; }
        .alert-refus    { background: #fef2f2; border: 1px solid #fca5a5; }
        .alert-attente  { background: #eff6ff; border: 1px solid #93c5fd; }
        .alert-livree   { background: #f0fdf4; border: 1px solid #86efac; }
    </style>
</head>
<body class="antialiased">
<div class="flex h-screen overflow-hidden">

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <div class="sidebar w-64 text-white flex flex-col shadow-xl flex-shrink-0">
        <div class="p-5 border-b border-white/20">
            <div class="flex items-center gap-3">
                <i class="fas fa-hand-holding-medical text-2xl"></i>
                <div>
                    <h1 class="text-lg font-bold leading-tight">PharmaConnect</h1>
                    <p class="text-xs opacity-70">Espace Client</p>
                </div>
            </div>
        </div>

        <div class="flex-1 py-5 overflow-y-auto">
            <div class="px-4 mb-4">
                <div class="bg-white/10 rounded-lg p-3 flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-sm truncate">{{ $user->prenom }} {{ $user->name }}</p>
                        <p class="text-xs opacity-70 truncate">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <nav class="space-y-0.5 px-2">
                <a href="{{ route('client.dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10">
                    <i class="fas fa-home w-4 text-center"></i><span class="text-sm">Tableau de bord</span>
                </a>
                <a href="{{ route('client.commandes') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-lg bg-white/10 border-l-4 border-green-400">
                    <i class="fas fa-shopping-cart w-4 text-center"></i><span class="text-sm">Mes commandes</span>
                </a>
                <a href="{{ route('client.nouvelle-commande') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10">
                    <i class="fas fa-plus-circle w-4 text-center"></i><span class="text-sm">Nouvelle commande</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10">
                    <i class="fas fa-user-cog w-4 text-center"></i><span class="text-sm">Mon profil</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-3 hover:bg-white/10 px-3 py-2 rounded-lg transition text-sm">
                    <i class="fas fa-sign-out-alt w-4 text-center"></i><span>Se déconnecter</span>
                </button>
            </form>
        </div>
    </div>

    {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
    <div class="flex-1 overflow-y-auto">

        {{-- Header --}}
        <div class="bg-white shadow-sm border-b sticky top-0 z-10">
            <div class="px-6 py-3">
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                    <a href="{{ route('client.commandes') }}" class="hover:text-green-600">Mes commandes</a>
                    <i class="fas fa-chevron-right text-gray-400" style="font-size:9px"></i>
                    <span class="text-green-600">Commande #{{ $commande->id }}</span>
                </div>
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-file-invoice text-green-600"></i>
                            Détail de la commande
                        </h2>
                        <p class="text-gray-400 text-xs mt-0.5">Commandé le {{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="status status-{{ $commande->statut }}">
                            @switch($commande->statut)
                                @case('en_attente')   <i class="fas fa-clock"></i> En attente @break
                                @case('en_attente_livreur')
                                @case('validee')      <i class="fas fa-check-circle"></i> Validée @break
                                @case('en_livraison') <i class="fas fa-truck"></i> En livraison @break
                                @case('livree')       <i class="fas fa-check-double"></i> Livrée @break
                                @case('refusee')      <i class="fas fa-times-circle"></i> Refusée @break
                                @default {{ $commande->statut }}
                            @endswitch
                        </span>
                        @if(!in_array($commande->statut, ['refusee', 'livree']))
                            <a href="{{ route('client.suivi-livraison', $commande->id) }}"
                               class="btn-primary text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center gap-1.5">
                                <i class="fas fa-truck"></i> Suivre la livraison
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-5">

            {{-- ── Barre de progression ── --}}
            <div class="bg-white rounded-xl shadow-sm p-5 mb-5">
                @php
                    $isEchec = $commande->livraison && $commande->livraison->statut === 'echouee';
                    $isValidee = in_array($commande->statut, ['validee', 'en_attente_livreur', 'en_livraison', 'livree']);
                    $isActive = in_array($commande->statut, ['validee', 'en_attente_livreur']);
                @endphp
                <div class="flex justify-between items-start">
                    {{-- Commandée --}}
                    <div class="progress-step completed">
                        <div class="progress-dot"><i class="fas fa-receipt"></i></div>
                        <p>Commandée</p>
                    </div>
                    {{-- Validée --}}
                    <div class="progress-step {{ $isValidee ? 'completed' : ($isActive ? 'active' : '') }}">
                        <div class="progress-dot"><i class="fas fa-check-circle"></i></div>
                        <p>Validée</p>
                    </div>
                    {{-- Préparée --}}
                    <div class="progress-step {{ in_array($commande->statut, ['en_livraison','livree']) ? 'completed' : '' }}">
                        <div class="progress-dot"><i class="fas fa-box-open"></i></div>
                        <p>Préparée</p>
                    </div>
                    {{-- En livraison --}}
                    <div class="progress-step {{ in_array($commande->statut, ['en_livraison','livree']) ? 'completed' : '' }}">
                        <div class="progress-dot"><i class="fas fa-truck"></i></div>
                        <p>En livraison</p>
                    </div>
                    {{-- Livrée ou Échec --}}
                    @if($isEchec)
                    <div class="progress-step failed">
                        <div class="progress-dot"><i class="fas fa-times"></i></div>
                        <p>Échec</p>
                    </div>
                    @else
                    <div class="progress-step {{ $commande->statut == 'livree' ? 'completed' : '' }}">
                        <div class="progress-dot"><i class="fas fa-home"></i></div>
                        <p>Livrée</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ── Alertes statut (échec / refus / livraison ok) ── --}}
            @if($isEchec && $commande->livraison->justification)
            <div class="alert-echec rounded-xl p-4 mb-5 flex items-start gap-3">
                <div class="w-9 h-9 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-orange-500"></i>
                </div>
                <div>
                    <p class="font-semibold text-orange-800 text-sm">Échec de livraison</p>
                    <p class="text-orange-700 text-sm mt-0.5"><strong>Motif :</strong> {{ $commande->livraison->justification }}</p>
                    <p class="text-orange-400 text-xs mt-1"><i class="fas fa-phone-alt mr-1"></i>Contactez la pharmacie pour reprogrammer votre livraison.</p>
                </div>
            </div>
            @endif

            @if($commande->statut == 'refusee')
            <div class="alert-refus rounded-xl p-4 mb-5 flex items-start gap-3">
                <div class="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-times-circle text-red-500"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-800 text-sm">Commande refusée</p>
                    <p class="text-red-700 text-sm mt-0.5">
                        <strong>Motif :</strong> {{ $commande->justification_refus ?? 'Aucune justification fournie' }}
                    </p>
                </div>
            </div>
            @endif

            @if($commande->statut == 'livree')
            <div class="alert-livree rounded-xl p-4 mb-5 flex items-start gap-3">
                <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-content flex-shrink-0">
                    <i class="fas fa-check-double text-green-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-800 text-sm">Commande livrée avec succès</p>
                    <p class="text-green-600 text-xs mt-0.5">Merci d'avoir utilisé PharmaConnect !</p>
                </div>
            </div>
            @endif

            {{-- ── Grille principale ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Colonne gauche (2/3) --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- Infos générales --}}
                    <div class="bg-white rounded-xl shadow-sm p-5 info-card">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-info-circle text-green-600"></i> Informations générales
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">N° commande</p>
                                <p class="font-bold text-gray-800 text-lg mt-0.5">#{{ $commande->id }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">Date</p>
                                <p class="font-semibold text-gray-700 mt-0.5">{{ $commande->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">Type de commande</p>
                                <p class="font-semibold text-gray-700 mt-0.5">
                                    @switch($commande->type_commande)
                                        @case('ordonnance') <i class="fas fa-file-prescription text-blue-500 mr-1"></i>Ordonnance @break
                                        @case('selection')  <i class="fas fa-pills text-green-500 mr-1"></i>Sélection @break
                                        @case('symptomes')  <i class="fas fa-stethoscope text-purple-500 mr-1"></i>Symptômes @break
                                        @default {{ $commande->type_commande }}
                                    @endswitch
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wide">Paiement</p>
                                <p class="font-semibold text-gray-700 mt-0.5">
                                    <i class="fas fa-money-bill-wave text-green-500 mr-1"></i>À la livraison
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Pharmacie --}}
                    <div class="bg-white rounded-xl shadow-sm p-5 info-card">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-store text-green-600"></i> Pharmacie
                        </h3>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-store text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}</p>
                                <p class="text-gray-500 text-sm mt-1">
                                    <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>{{ $commande->pharmacien->user->adresse ?? 'Adresse non renseignée' }}
                                </p>
                                <p class="text-gray-500 text-sm">
                                    <i class="fas fa-phone mr-1 text-gray-400"></i>{{ $commande->pharmacien->user->tel ?? 'Téléphone non renseigné' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Médicaments --}}
                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-pills text-green-600"></i> Médicaments commandés
                        </h3>
                        @if($commande->ligneMedicaments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                                        <th class="px-4 py-2.5 text-left rounded-l-lg">Médicament</th>
                                        <th class="px-4 py-2.5 text-center">Qté</th>
                                        <th class="px-4 py-2.5 text-right">Prix unitaire</th>
                                        <th class="px-4 py-2.5 text-right rounded-r-lg">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($commande->ligneMedicaments as $item)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <p class="font-medium text-gray-800">{{ $item->medicament->nom }}</p>
                                            @if($item->medicament->necessite_ordonnance)
                                                <span class="text-xs text-red-500"><i class="fas fa-prescription mr-0.5"></i>Ordonnance requise</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center text-gray-700">{{ $item->quantite }}</td>
                                        <td class="px-4 py-3 text-right text-gray-600">{{ number_format($item->prix_total / $item->quantite, 2) }} MAD</td>
                                        <td class="px-4 py-3 text-right font-semibold text-green-600">{{ number_format($item->prix_total, 2) }} MAD</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-4 py-3 text-right font-bold text-gray-700 text-sm">Total</td>
                                        <td class="px-4 py-3 text-right font-bold text-green-600 text-base">
                                            {{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-10">
                            <i class="fas fa-hourglass-half text-3xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 text-sm">En attente de validation du pharmacien</p>
                            <p class="text-gray-400 text-xs mt-1">Le pharmacien va vous proposer des médicaments adaptés</p>
                        </div>
                        @endif
                    </div>

                </div>

                {{-- Colonne droite (1/3) --}}
                <div class="space-y-5">

                    {{-- Résumé --}}
                    <div class="bg-white rounded-xl shadow-sm p-5 info-card">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-receipt text-green-600"></i> Résumé
                        </h3>
                        <div class="space-y-2.5 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>Sous-total</span>
                                <span>{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Frais de livraison</span>
                                <span class="text-green-600 font-medium">Gratuit</span>
                            </div>
                            <div class="border-t border-gray-100 pt-2.5 flex justify-between">
                                <span class="font-bold text-gray-800">Total</span>
                                <span class="font-bold text-green-600 text-base">{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                            </div>
                        </div>
                    </div>

                    {{-- Adresse de livraison --}}
                    <div class="bg-white rounded-xl shadow-sm p-5 info-card">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-green-600"></i> Adresse de livraison
                        </h3>
                        <div class="flex items-start gap-3 text-sm">
                            <i class="fas fa-home text-gray-400 mt-0.5"></i>
                            <div>
                                <p class="text-gray-700">{{ $user->adresse ?? 'Adresse non renseignée' }}</p>
                                <p class="text-gray-400 mt-1">Tél : {{ $user->tel ?? 'Non renseigné' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Ordonnance --}}
                    @if($commande->ordonnance)
                    <div class="bg-white rounded-xl shadow-sm p-5 info-card">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-file-prescription text-green-600"></i> Ordonnance
                        </h3>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                            <div class="text-sm">
                                <p class="text-gray-500">Téléchargée le {{ $commande->ordonnance->date_telechargement->format('d/m/Y') }}</p>
                                <a href="{{ asset('storage/' . $commande->ordonnance->fichier) }}" target="_blank"
                                   class="text-green-600 hover:text-green-700 font-medium">
                                    <i class="fas fa-download mr-1"></i>Voir l'ordonnance
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    {{-- Proposition du pharmacien --}}
                    @if($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() > 0 && $commande->statut == 'en_attente')
                    <div class="proposition-card rounded-xl p-5">
                        <h3 class="font-bold text-purple-800 mb-3 flex items-center gap-2 text-sm">
                            <i class="fas fa-prescription-bottle text-purple-600"></i> Proposition du pharmacien
                        </h3>
                        <div class="space-y-2 text-sm">
                            @foreach($commande->ligneMedicaments as $item)
                            <div class="flex justify-between items-center border-b border-purple-200 pb-2">
                                <div>
                                    <p class="font-medium text-purple-900">{{ $item->medicament->nom }}</p>
                                    <p class="text-xs text-purple-500">Qté : {{ $item->quantite }}</p>
                                </div>
                                <p class="font-bold text-purple-700">{{ number_format($item->prix_total, 2) }} MAD</p>
                            </div>
                            @endforeach
                            <div class="flex justify-between pt-1 font-bold text-purple-900 text-sm">
                                <span>Total</span>
                                <span>{{ number_format($commande->ligneMedicaments->sum('prix_total'), 2) }} MAD</span>
                            </div>
                        </div>
                        <div class="flex gap-2 mt-4">
                            <form method="POST" action="{{ route('client.accepter.proposition', $commande->id) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-xs font-medium transition flex items-center justify-center gap-1.5">
                                    <i class="fas fa-check"></i> Accepter
                                </button>
                            </form>
                            <form method="POST" action="{{ route('client.refuser.proposition', $commande->id) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition flex items-center justify-center gap-1.5">
                                    <i class="fas fa-times"></i> Refuser
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif

                    {{-- En attente de proposition --}}
                    @if($commande->type_commande == 'symptomes' && $commande->ligneMedicaments->count() == 0 && $commande->statut == 'en_attente')
                    <div class="alert-attente rounded-xl p-4 text-sm">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                            <div class="text-blue-700">
                                <p class="font-semibold">Demande envoyée</p>
                                <p class="mt-0.5 text-xs">Le pharmacien analysera vos symptômes et vous proposera des médicaments sous 24h.</p>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- ── Boutons action bas de page ── --}}
            <div class="flex gap-3 mt-5">
                <a href="{{ route('client.commandes') }}"
                   class="flex items-center justify-center gap-2 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm text-gray-700 font-medium">
                    <i class="fas fa-arrow-left text-gray-400"></i> Retour aux commandes
                </a>
                @if(!in_array($commande->statut, ['refusee', 'livree']))
                    <a href="{{ route('client.suivi-livraison', $commande->id) }}"
                       class="btn-primary flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-white text-sm font-medium">
                        <i class="fas fa-truck"></i> Suivre ma livraison
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
</body>
</html>