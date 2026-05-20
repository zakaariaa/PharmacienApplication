<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PharmaConnect - Commande par ordonnance</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0fdf4; }
        .sidebar { background: linear-gradient(180deg, #064e3b 0%, #065f46 100%); }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .btn-primary { background: linear-gradient(135deg, #0bbc69 0%, #089754 100%); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4); }
        .drop-zone { border: 2px dashed #cbd5e1; transition: all 0.3s ease; }
        .drop-zone.drag-over { border-color: #0bbc69; background: #f0fdf4; }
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
                        <a href="{{ route('client.nouvelle-commande') }}" class="hover:text-green-600">Pharmacies</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <a href="{{ route('client.choisir-type', $pharmacie->id) }}" class="hover:text-green-600">Type de commande</a>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="text-green-600">Ordonnance</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-file-prescription text-blue-600 mr-2"></i> Commande par ordonnance
                    </h2>
                    <p class="text-gray-600 mt-1">Téléchargez votre ordonnance scannée ou en photo</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="max-w-2xl mx-auto">
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <!-- Informations pharmacie -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <h3 class="font-semibold text-gray-800 mb-2">Pharmacie sélectionnée</h3>
                            <p class="text-gray-700">{{ $pharmacie->nom_pharmacie }}</p>
                            <p class="text-gray-500 text-sm">{{ $pharmacie->pharmacien->adresse ?? '' }}</p>
                        </div>

                        <form method="POST" action="{{ route('client.commande.ordonnance.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="pharmacie_id" value="{{ $pharmacie->id }}">

                            <!-- Zone d'upload -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-medium mb-2">
                                    <i class="fas fa-upload text-blue-600 mr-2"></i> Télécharger l'ordonnance
                                </label>
                                <div id="dropZone" class="drop-zone border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-green-500 transition">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-gray-600">Glissez votre fichier ici ou cliquez pour sélectionner</p>
                                    <p class="text-gray-400 text-sm mt-1">Formats acceptés : JPG, PNG, PDF (Max 2MB)</p>
                                    <input type="file" name="ordonnance" id="fileInput" class="hidden" accept=".jpg,.jpeg,.png,.pdf">
                                </div>
                                @error('ordonnance')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <div id="fileInfo" class="mt-3 hidden">
                                    <div class="bg-green-50 rounded-lg p-3 flex items-center gap-3">
                                        <i class="fas fa-file-pdf text-green-600 text-2xl"></i>
                                        <div class="flex-1">
                                            <p id="fileName" class="text-sm font-medium text-gray-700"></p>
                                            <p id="fileSize" class="text-xs text-gray-500"></p>
                                        </div>
                                        <button type="button" id="removeFile" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons -->
                            <div class="flex gap-4">
                                <a href="{{ route('client.choisir-type', $pharmacie->id) }}" 
                                   class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fas fa-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="flex-1 btn-primary text-white px-4 py-2 rounded-lg">
                                    <i class="fas fa-check"></i> Valider ma commande
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const removeFile = document.getElementById('removeFile');

        dropZone.addEventListener('click', () => fileInput.click());
        
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('drag-over');
        });
        
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('drag-over');
        });
        
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const file = e.dataTransfer.files[0];
            if (file) handleFile(file);
        });
        
        fileInput.addEventListener('change', (e) => {
            if (e.target.files[0]) handleFile(e.target.files[0]);
        });
        
        function handleFile(file) {
            fileName.textContent = file.name;
            fileSize.textContent = (file.size / 1024).toFixed(2) + ' KB';
            fileInfo.classList.remove('hidden');
            
            // Créer un FileList pour l'input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;
        }
        
        removeFile.addEventListener('click', () => {
            fileInput.value = '';
            fileInfo.classList.add('hidden');
        });
    </script>
</body>
</html>