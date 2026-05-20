<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Commande par symptômes</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .sidebar-item { transition: all 0.3s ease; }
        .sidebar-item:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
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
                    <a href="{{ route('client.dashboard') }}" class="sidebar-item block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-home w-5"></i> <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('client.commandes') }}" class="sidebar-item block px-6 py-3 hover:bg-white/10 transition">
                        <i class="fas fa-shopping-cart w-5"></i> <span class="ml-3">Mes commandes</span>
                    </a>
                    <a href="{{ route('client.nouvelle-commande') }}" class="sidebar-item block px-6 py-3 bg-white/10 border-l-4 border-green-400">
                        <i class="fas fa-plus-circle w-5"></i> <span class="ml-3">Nouvelle commande</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="sidebar-item block px-6 py-3 hover:bg-white/10 transition">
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
                        <a href="#" class="hover:text-green-600">{{ $pharmacie->nom_pharmacie }}</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Description des symptômes</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Description de vos symptômes
                    </h2>
                    <p class="text-gray-600 mt-1">Remplissez ce formulaire pour obtenir des conseils personnalisés</p>
                </div>
            </div>

            <div class="px-8 py-6 max-w-2xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <form method="POST" action="{{ route('client.commande.symptomes.store') }}">
                        @csrf
                        <input type="hidden" name="pharmacie_id" value="{{ $pharmacie->id }}">
                        
                        <!-- Âge du patient -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                <i class="fas fa-calendar-alt text-purple-500 mr-2"></i> Âge du patient
                            </label>
                            <input type="number" name="age" required 
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-purple-500 focus:outline-none"
                                placeholder="Ex: 35"
                                min="0" max="120">
                            <p class="text-xs text-gray-400 mt-1">Âge du patient pour adapter la recommandation</p>
                        </div>

                        <!-- Description des symptômes -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                <i class="fas fa-stethoscope text-purple-500 mr-2"></i> Description des symptômes
                            </label>
                            <textarea name="description" rows="6" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-purple-500 focus:outline-none"
                                placeholder="Décrivez vos symptômes en détail...&#10;&#10;Exemples :&#10;- Fièvre depuis 2 jours&#10;- Toux sèche&#10;- Maux de tête&#10;- Fatigue générale"></textarea>
                            <p class="text-xs text-gray-400 mt-1">Plus la description est précise, meilleur sera le conseil</p>
                        </div>

                        <!-- Allergies connues -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                <i class="fas fa-allergies text-purple-500 mr-2"></i> Allergies connues (optionnel)
                            </label>
                            <textarea name="allergies" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-purple-500 focus:outline-none"
                                placeholder="Listez vos allergies si vous en avez...&#10;&#10;Exemples :&#10;- Pénicilline&#10;- Arachides&#10;- Pollen"></textarea>
                            <p class="text-xs text-gray-400 mt-1">Cette information est importante pour éviter tout risque</p>
                        </div>

                        <!-- Traitements en cours -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                <i class="fas fa-pills text-purple-500 mr-2"></i> Traitements en cours (optionnel)
                            </label>
                            <textarea name="traitements" rows="2"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-purple-500 focus:outline-none"
                                placeholder="Médicaments que vous prenez actuellement..."></textarea>
                        </div>

                        <!-- Avis -->
                        <div class="mb-6 bg-purple-50 rounded-lg p-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="consentement" required class="w-4 h-4">
                                <span class="text-sm text-gray-700">
                                    J'ai bien noté que les conseils du pharmacien sont à titre indicatif et ne remplacent pas une consultation médicale.
                                </span>
                            </label>
                        </div>

                        <div class="flex justify-between items-center pt-4">
                            <a href="{{ route('client.choisir-type', $pharmacie->id) }}" 
                               class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn-primary text-white px-8 py-3 rounded-lg font-semibold">
                                <i class="fas fa-paper-plane"></i> Envoyer ma demande
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 text-center">
                            <i class="fas fa-shield-alt"></i> Vos informations sont confidentielles et sécurisées
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>