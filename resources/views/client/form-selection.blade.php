<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MEDICONNECT - Commande par sélection</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .cart-badge { position: fixed; bottom: 30px; right: 30px; z-index: 1000; }
        .quantity-btn { width: 32px; height: 32px; border-radius: 8px; background: #f3f4f6; transition: all 0.2s; cursor: pointer; }
        .quantity-btn:hover:not(:disabled) { background: #0bbc69; color: white; }
        .quantity-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .medicament-card { transition: all 0.2s; }
        .medicament-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .medicament-disabled { opacity: 0.6; background-color: #f9fafb; }
        .search-input:focus { box-shadow: 0 0 0 3px rgba(11, 188, 105, 0.1); }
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
                        <h1 class="text-xl font-bold">MEDICONNECT</h1>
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
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <a href="{{ route('client.nouvelle-commande') }}" class="hover:text-green-600">Pharmacies</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('client.choisir-type', $pharmacie->id) }}" class="hover:text-green-600">Type de commande</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Sélection</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-pills text-green-600 mr-2"></i> Commande par sélection
                    </h2>
                    <p class="text-gray-600 mt-1">Choisissez vos médicaments dans le catalogue</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <!-- Pharmacie info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-2">{{ $pharmacie->nom_pharmacie }}</h3>
                    <p class="text-gray-500 text-sm">{{ $pharmacie->pharmacien->adresse ?? 'Adresse non renseignée' }} | {{ $pharmacie->pharmacien->tel ?? 'Téléphone non renseigné' }}</p>
                </div>

                <!-- Barre de recherche -->
                <div class="mb-6">
                    <div class="relative max-w-md">
                        <input type="text" 
                               id="searchMedicament" 
                               placeholder=" Rechercher un médicament par nom..." 
                               class="search-input w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        <button id="clearSearch" class="absolute right-3 top-2 text-gray-400 hover:text-gray-600 hidden">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <p id="searchResultCount" class="text-sm text-gray-500 mt-2 hidden"></p>
                </div>

                <!-- Catalogue médicaments -->
                <form method="POST" action="{{ route('client.commande.selection.store') }}" id="commandeForm">
                    @csrf
                    <input type="hidden" name="pharmacie_id" value="{{ $pharmacie->id }}">
                    <input type="hidden" name="medicaments" id="medicamentsInput">

                    <div id="medicamentsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        @forelse($medicaments as $medicament)
                        <div class="medicament-card bg-white rounded-lg shadow-sm border p-4 medicament-item @if($medicament->necessite_ordonnance) medicament-disabled @endif" data-nom="{{ strtolower($medicament->nom) }}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $medicament->nom }}</h4>
                                    @if($medicament->necessite_ordonnance)
                                        <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full">
                                            <i class="fas fa-prescription-bottle"></i> Ordonnance requise
                                        </span>
                                    @endif
                                </div>
                                <span class="text-green-600 font-bold">{{ number_format($medicament->prix_unitaire, 2) }} MAD</span>
                            </div>
                            
                            <p class="text-gray-500 text-sm mb-3">{{ $medicament->description ?? 'Aucune description' }}</p>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-400">Stock: {{ $medicament->quantite_stock }}</span>
                                <div class="flex items-center gap-2">
                                    @if($medicament->necessite_ordonnance)
                                        <button type="button" class="quantity-btn" disabled>
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <span id="qty-{{ $medicament->id }}" class="w-8 text-center font-medium text-gray-400">0</span>
                                        <button type="button" class="quantity-btn" disabled>
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <span class="text-xs text-red-500 ml-1">(Ordonnance requise)</span>
                                    @else
                                        <button type="button" class="quantity-btn decrement" data-id="{{ $medicament->id }}">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <span id="qty-{{ $medicament->id }}" class="w-8 text-center font-medium">0</span>
                                        <button type="button" class="quantity-btn increment" data-id="{{ $medicament->id }}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Aucun médicament disponible dans cette pharmacie</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Boutons -->
                    <div class="flex gap-4">
                        <a href="{{ route('client.choisir-type', $pharmacie->id) }}" 
                           class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <button type="button" id="validerCommande" class="flex-1 btn-primary text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-check"></i> Valider ma commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panier flottant -->
    <div class="cart-badge bg-white rounded-full shadow-lg p-3 hidden" id="cartBadge">
        <div class="flex items-center gap-2">
            <i class="fas fa-shopping-cart text-green-600"></i>
            <span id="cartCount" class="font-bold text-gray-800">0</span>
        </div>
    </div>

    <script>
        // Stockage du panier
        let cart = {};
        
        // Mettre à jour l'affichage
        function updateDisplay() {
            let totalItems = 0;
            for(let id in cart) {
                totalItems += cart[id];
                const qtyElement = document.getElementById(`qty-${id}`);
                if(qtyElement) {
                    qtyElement.textContent = cart[id];
                }
            }
            
            const cartBadge = document.getElementById('cartBadge');
            const cartCount = document.getElementById('cartCount');
            
            if(totalItems > 0) {
                cartBadge.classList.remove('hidden');
                cartCount.textContent = totalItems;
            } else {
                cartBadge.classList.add('hidden');
            }
        }
        
        // Incrémenter
        function increment(id) {
            if(!cart[id]) cart[id] = 0;
            cart[id]++;
            updateDisplay();
        }
        
        // Décrémenter
        function decrement(id) {
    if(cart[id] && cart[id] > 0) {
        cart[id]--;
        if(cart[id] === 0) {
            delete cart[id];
            // Mettre à jour l'affichage du compteur à 0
            document.getElementById(`qty-${id}`).textContent = '0';
        }
        updateDisplay();
    }
}
        
        // Attacher les événements (uniquement pour les boutons non désactivés)
        document.querySelectorAll('.increment').forEach(btn => {
            btn.addEventListener('click', () => increment(btn.dataset.id));
        });
        
        document.querySelectorAll('.decrement').forEach(btn => {
            btn.addEventListener('click', () => decrement(btn.dataset.id));
        });
        
        // === BARRE DE RECHERCHE ===
        const searchInput = document.getElementById('searchMedicament');
        const clearSearchBtn = document.getElementById('clearSearch');
        const searchResultCount = document.getElementById('searchResultCount');
        const medicamentItems = document.querySelectorAll('.medicament-item');
        
        function filterMedicaments() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            
            medicamentItems.forEach(item => {
                const nom = item.getAttribute('data-nom');
                if (searchTerm === '' || nom.includes(searchTerm)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Afficher/masquer le bouton clear
            if (searchTerm !== '') {
                clearSearchBtn.classList.remove('hidden');
                searchResultCount.classList.remove('hidden');
                searchResultCount.innerHTML = `<i class="fas fa-chart-line mr-1"></i> ${visibleCount} médicament(s) trouvé(s)`;
            } else {
                clearSearchBtn.classList.add('hidden');
                searchResultCount.classList.add('hidden');
            }
        }
        
        searchInput.addEventListener('input', filterMedicaments);
        
        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            filterMedicaments();
            searchInput.focus();
        });
        
        // Valider la commande
        document.getElementById('validerCommande').addEventListener('click', function() {
            const medicaments = [];
            for(let id in cart) {
                if(cart[id] > 0) {
                    medicaments.push({
                        id: parseInt(id),
                        quantite: cart[id]
                    });
                }
            }
            
            if(medicaments.length === 0) {
                alert('Veuillez sélectionner au moins un médicament');
                return;
            }
            
            document.getElementById('medicamentsInput').value = JSON.stringify(medicaments);
            document.getElementById('commandeForm').submit();
        });
    </script>
</body>
</html>