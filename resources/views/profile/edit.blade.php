<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Mon profil</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .info-card { transition: all 0.3s ease; }
        .info-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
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
                    <a href="{{ route('profile.edit') }}" class="nav-link block px-6 py-3 bg-white/10 border-l-4 border-green-400">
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
                        <a href="{{ route('client.dashboard') }}" class="hover:text-green-600">Dashboard</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Mon profil</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-user-circle text-green-600 mr-2"></i> Mon profil
                    </h2>
                    <p class="text-gray-600 mt-1">Gérez vos informations personnelles</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="max-w-4xl mx-auto">
                    <!-- Messages flash -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
                            <span><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</span>
                            <button onclick="this.parentElement.remove()" class="text-green-700">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
                            <span><i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}</span>
                            <button onclick="this.parentElement.remove()" class="text-red-700">&times;</button>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Photo et infos rapides -->
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-xl shadow-sm p-6 text-center info-card">
                                <div class="w-32 h-32 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-user text-white text-5xl"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $user->prenom }} {{ $user->name }}</h3>
                                <p class="text-gray-500 text-sm mb-2">{{ $user->email }}</p>
                                <p class="text-xs text-gray-400">
                                    <i class="fas fa-calendar-alt mr-1"></i> Membre depuis {{ $user->created_at->format('d/m/Y') }}
                                </p>
                                <div class="mt-4 pt-4 border-t">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Compte client
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Formulaire modification -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-xl shadow-sm p-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-edit text-green-600 mr-2"></i> Modifier mes informations
                                </h3>

                                <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
                                    @csrf
                                    @method('PATCH')

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                                <i class="fas fa-user text-gray-400 mr-1"></i> Nom
                                            </label>
                                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">
                                                <i class="fas fa-user text-gray-400 mr-1"></i> Prénom
                                            </label>
                                            <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $user->prenom) }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                            @error('prenom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-envelope text-gray-400 mr-1"></i> Email
                                        </label>
                                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="tel" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-phone text-gray-400 mr-1"></i> Téléphone
                                        </label>
                                        <input type="tel" name="tel" id="tel" value="{{ old('tel', $user->tel) }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        @error('tel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Adresse de livraison
                                        </label>
                                        <textarea name="adresse" id="adresse" rows="3"
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ old('adresse', $user->adresse) }}</textarea>
                                        @error('adresse') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="flex gap-3 pt-2">
                                        <button type="submit" class="flex-1 btn-primary text-white px-4 py-2 rounded-lg">
                                            <i class="fas fa-save mr-2"></i> Enregistrer les modifications
                                        </button>
                                        <a href="{{ route('client.dashboard') }}" class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            <i class="fas fa-times mr-2"></i> Annuler
                                        </a>
                                    </div>
                                </form>
                            </div>

                            <!-- Changer mot de passe -->
                            <div class="bg-white rounded-xl shadow-sm p-6 mt-6">
                                <h3 class="font-bold text-lg text-gray-800 mb-4">
                                    <i class="fas fa-key text-green-600 mr-2"></i> Changer mon mot de passe
                                </h3>

                                <form method="POST" action="{{ route('profile.update') }}" id="passwordForm">
                                    @csrf
                                    @method('PATCH')

                                    <div class="mb-4">
                                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-lock text-gray-400 mr-1"></i> Mot de passe actuel
                                        </label>
                                        <input type="password" name="current_password" id="current_password"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-lock text-gray-400 mr-1"></i> Nouveau mot de passe
                                        </label>
                                        <input type="password" name="password" id="password"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                            <i class="fas fa-lock text-gray-400 mr-1"></i> Confirmer le nouveau mot de passe
                                        </label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>

                                    <button type="submit" name="update_password" value="1" class="w-full btn-primary text-white px-4 py-2 rounded-lg">
                                        <i class="fas fa-key mr-2"></i> Changer mon mot de passe
                                    </button>
                                </form>
                            </div>

                            <!-- Supprimer le compte -->
                            <div class="bg-red-50 border border-red-200 rounded-xl shadow-sm p-6 mt-6">
                                <h3 class="font-bold text-lg text-red-800 mb-2">
                                    <i class="fas fa-trash-alt text-red-600 mr-2"></i> Zone dangereuse
                                </h3>
                                <p class="text-sm text-red-600 mb-4">
                                    Une fois votre compte supprimé, toutes vos données seront définitivement effacées.
                                </p>
                                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                                        <i class="fas fa-trash-alt mr-2"></i> Supprimer mon compte
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>