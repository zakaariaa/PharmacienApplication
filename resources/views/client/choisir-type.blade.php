<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Type de commande</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .type-card { transition: all 0.3s ease; cursor: pointer; }
        .type-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="antialiased">
    <div class="flex h-screen">
        <!-- Sidebar (identique) -->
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
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <a href="{{ route('client.nouvelle-commande') }}" class="hover:text-green-600">Pharmacies</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">{{ $pharmacie->nom_pharmacie }}</span>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span>Type de commande</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Comment souhaitez-vous commander ?
                    </h2>
                    <p class="text-gray-600 mt-1">Choisissez la méthode qui vous convient</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Option 1: Ordonnance -->
                    <a href="{{ route('client.commande.ordonnance.form', $pharmacie->id) }}" class="type-card bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 text-center">
                            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-file-prescription text-blue-600 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Par ordonnance</h3>
                            <p class="text-gray-500 text-sm">
                                Téléchargez votre ordonnance
                            </p>
                            <div class="mt-4">
                                <span class="text-blue-600 text-sm">Je choisis →</span>
                            </div>
                        </div>
                    </a>

                    <!-- Option 2: Sélection -->
                    <a href="{{ route('client.commande.selection.form', $pharmacie->id) }}" class="type-card bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 text-center">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-pills text-green-600 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Par sélection</h3>
                            <p class="text-gray-500 text-sm">
                                Choisissez vos médicaments dans le catalogue
                            </p>
                            <div class="mt-4">
                                <span class="text-green-600 text-sm">Je choisis →</span>
                            </div>
                        </div>
                    </a>

                    <!-- Option 3: Symptômes -->
                    <a href="{{ route('client.commande.symptomes.form', $pharmacie->id) }}" class="type-card bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-6 text-center">
                            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-stethoscope text-purple-600 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Par symptômes</h3>
                            <p class="text-gray-500 text-sm">
                                Décrivez vos symptômes, le pharmacien vous conseille
                            </p>
                            <div class="mt-4">
                                <span class="text-purple-600 text-sm">Je choisis →</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>