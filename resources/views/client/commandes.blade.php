{{-- resources/views/client/commandes.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Mes commandes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        .sidebar { background: linear-gradient(180deg, #065f46 0%, #064e3b 100%); }

        .sidebar-item { transition: all 0.2s ease; }
        .sidebar-item:hover { background: rgba(255,255,255,0.1); transform: translateX(4px); }
        .sidebar-item.active { background: rgba(255,255,255,0.15); border-left: 3px solid #10b981; }

        .btn-primary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); transition: all 0.2s ease; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 20px -5px rgba(16,185,129,0.4); }

        .status-badge { padding: 0.2rem 0.6rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 3px; }
        .status-en_attente  { background: #fef3c7; color: #d97706; }
        .status-en_cours     { background: #f3f4f6; color: #374151; }
        .status-validee     { background: #d1fae5; color: #059669; }
        .status-preparation { background: #dbeafe; color: #2563eb; }
        .status-en_livraison{ background: #ede9fe; color: #7c3aed; }
        .status-livree      { background: #d1fae5; color: #059669; }
        .status-refusee     { background: #fee2e2; color: #dc2626; }

        .order-card { transition: all 0.25s ease; }
        .order-card:hover { transform: translateY(-2px); box-shadow: 0 12px 20px -5px rgba(0,0,0,0.09); }
    </style>
</head>
<body class="bg-gray-50">
<div class="flex h-screen overflow-hidden">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar w-64 text-white flex flex-col shadow-2xl flex-shrink-0">

        {{-- Logo --}}
        <div class="p-5 border-b border-white/20">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-hand-holding-medical text-lg"></i>
                </div>
                <div>
                    <h1 class="text-base font-bold leading-tight">PharmaConnect</h1>
                    <p class="text-xs opacity-70">Espace Client</p>
                </div>
            </div>
        </div>

        {{-- User Info --}}
        <div class="px-4 py-4 border-b border-white/20">
            <div class="bg-white/10 rounded-lg p-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-sm truncate">{{ $user->prenom ?? $user->name }}</p>
                    <p class="text-xs opacity-70 truncate">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            <a href="{{ route('client.dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg">
                <i class="fas fa-home w-4 text-center text-sm"></i>
                <span class="text-sm">Tableau de bord</span>
            </a>
            <a href="{{ route('client.commandes') }}" class="sidebar-item active flex items-center gap-3 px-3 py-2.5 rounded-lg">
                <i class="fas fa-shopping-cart w-4 text-center text-sm"></i>
                <span class="text-sm">Mes commandes</span>
            </a>
            <a href="{{ route('client.nouvelle-commande') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg">
                <i class="fas fa-plus-circle w-4 text-center text-sm"></i>
                <span class="text-sm">Nouvelle commande</span>
            </a>
            <a href="#" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg">
                <i class="fas fa-truck w-4 text-center text-sm"></i>
                <span class="text-sm">Suivi livraison</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-lg">
                <i class="fas fa-user-cog w-4 text-center text-sm"></i>
                <span class="text-sm">Mon profil</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-3 border-t border-white/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm">
                    <i class="fas fa-sign-out-alt w-4 text-center text-sm"></i>
                    <span>Se déconnecter</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <main class="flex-1 overflow-y-auto">

        {{-- Header --}}
        <header class="bg-white shadow-sm border-b sticky top-0 z-10">
            <div class="px-6 py-3 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-emerald-600"></i> Mes commandes
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Suivez l'état de vos commandes</p>
                </div>
                <a href="{{ route('client.nouvelle-commande') }}"
                   class="btn-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 text-sm font-medium shadow">
                    <i class="fas fa-plus"></i> Nouvelle commande
                </a>
            </div>
        </header>

        <div class="px-6 py-5">

            @if($commandes->isEmpty())
            {{-- Aucune commande --}}
            <div class="bg-white rounded-xl shadow-sm p-14 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-inbox text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-1">Aucune commande</h3>
                <p class="text-gray-500 text-sm mb-5">Vous n'avez pas encore passé de commande.</p>
                <a href="{{ route('client.nouvelle-commande') }}"
                   class="btn-primary text-white px-5 py-2 rounded-lg inline-flex items-center gap-2 text-sm shadow">
                    <i class="fas fa-plus"></i> Passer ma première commande
                </a>
            </div>

            @else
            {{-- Liste des commandes --}}
            <div class="space-y-3">
                @foreach($commandes as $commande)
                <div class="order-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4">

                        {{-- En-tête card --}}
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3 pb-3 border-b border-gray-100 gap-2">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-receipt text-emerald-600"></i>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-400">N° commande</span>
                                    <h3 class="text-base font-bold text-gray-800 leading-tight">#{{ $commande->id }}</h3>
                                </div>
                            </div>
                            <span class="status-badge status-{{ $commande->statut }}">
                                @switch($commande->statut)
                                    @case('en_attente')   <i class="fas fa-clock"></i> En attente @break
                                    @case('en_cours')     <i class="fas fa-spinner"></i> En cours @break
                                    @case('validee')      <i class="fas fa-check-circle"></i> Validée @break
                                    @case('preparation')  <i class="fas fa-box"></i> Préparation @break
                                    @case('en_livraison') <i class="fas fa-truck"></i> En livraison @break
                                    @case('livree')       <i class="fas fa-check-double"></i> Livrée @break
                                    @case('refusee')      <i class="fas fa-times-circle"></i> Refusée @break
                                    @default {{ $commande->statut }}
                                @endswitch
                            </span>
                        </div>

                        {{-- Détails --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Date</p>
                                <p class="font-medium text-gray-700">
                                    <i class="far fa-calendar-alt text-gray-400 mr-1"></i>
                                    {{ $commande->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Pharmacie</p>
                                <p class="font-medium text-gray-700 truncate">
                                    <i class="fas fa-store text-gray-400 mr-1"></i>
                                    {{ $commande->pharmacien->nom_pharmacie ?? 'En attente' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Type</p>
                                <p class="font-medium text-gray-700">
                                    @switch($commande->type_commande)
                                        @case('ordonnance') <i class="fas fa-file-pdf text-red-500 mr-1"></i>Ordonnance @break
                                        @case('selection')  <i class="fas fa-pills text-emerald-500 mr-1"></i>Sélection @break
                                        @case('symptomes')  <i class="fas fa-stethoscope text-blue-500 mr-1"></i>Symptômes @break
                                        @default {{ $commande->type_commande }}
                                    @endswitch
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Total</p>
                                <p class="font-bold text-emerald-600">
                                    {{ number_format($commande->ligneMedicaments->sum('prix_total') ?? 0, 2) }} MAD
                                </p>
                            </div>
                        </div>

                        {{-- Action --}}
                        <div class="flex justify-end pt-2.5 border-t border-gray-100">
                            <a href="{{ route('client.suivi-commande', $commande->id) }}"
                               class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-700 font-medium text-sm transition">
                                <i class="fas fa-eye text-xs"></i> Voir le détail
                                <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if(method_exists($commandes, 'links'))
            <div class="mt-5">{{ $commandes->links() }}</div>
            @endif

            @endif
        </div>
    </main>
</div>
</body>
</html>