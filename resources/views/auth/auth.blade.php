<x-guest-layout>
    <style>
        /* Thème pharmaceutique - Vert */
        .auth-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e5e7eb;
            gap: 1rem;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 0.75rem 1rem;
            cursor: pointer;
            font-weight: 600;
            color: #6b8077;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            background: none;
            border: none;
            font-size: 1rem;
        }

        .auth-tab.active {
            color: #0bbc69;
            border-bottom-color: #0bbc69;
        }

        .auth-tab:hover:not(.active) {
            color: #3ea943;
            border-bottom-color: #d1d5db;
        }

        .auth-form {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .auth-form.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .grid-cols-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        @media (max-width: 640px) {
            .grid-cols-2 {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        /* Couleurs personnalisées pour les inputs */
        input:focus, textarea:focus, select:focus {
            border-color: #0bbc69 !important;
            ring-color: #0bbc69 !important;
            box-shadow: 0 0 0 3px rgba(11, 188, 105, 0.1) !important;
        }

        /* Checkbox personnalisée */
        input[type="checkbox"]:checked {
            background-color: #0bbc69 !important;
            border-color: #0bbc69 !important;
        }

        /* Bouton personnalisé */
        .btn-primary {
            background: linear-gradient(135deg, #0bbc69 0%, #089754 100%);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(11, 188, 105, 0.4);
        }

        /* Lien mot de passe oublié */
        .forgot-link {
            color: #0bbc69;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #089754;
        }

        /* Message d'erreur */
        .error-text {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        /* Badge pharmaceutique */
        .pharma-badge {
            display: inline-block;
            background: rgba(11, 188, 105, 0.1);
            color: #0bbc69;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }
    </style>

    <div>
        
        <!-- Onglets -->
        <div class="auth-tabs">
            <button type="button" class="auth-tab active" data-tab="login">
                <i class="fas fa-sign-in-alt"></i> Connexion zakaaaaaria
            </button>
            <button type="button" class="auth-tab" data-tab="register">
                <i class="fas fa-user-plus"></i> Inscription
            </button>
        </div>

        <!-- Formulaire Login -->
        <div id="login-form" class="auth-form active">
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <div>
                    <x-input-label for="login_email" :value="__('Email')" />
                    <x-text-input id="login_email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error :messages="$errors->login->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="login_password" :value="__('Mot de passe')" />
                    <x-text-input id="login_password" class="block mt-1 w-full" type="password" name="password" required />
                    <x-input-error :messages="$errors->login->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a class="underline text-sm text-green-600 hover:text-green-700" href="{{ route('password.request') }}">
                        <i class="fas fa-key"></i> {{ __('Mot de passe oublié ?') }}
                    </a>
                    <x-primary-button class="btn-primary">
                        <i class="fas fa-sign-in-alt"></i> {{ __('Se connecter') }}
                    </x-primary-button>
                </div>
            </form>
        </div>

        <!-- Formulaire Register -->
        <div id="register-form" class="auth-form">
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <!-- Nom et Prénom -->
                <div class="grid-cols-2">
                    <div>
                        <x-input-label for="nom" :value="__('Nom')" />
                        <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" :value="old('nom')" required />
                        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="prenom" :value="__('Prénom')" />
                        <x-text-input id="prenom" class="block mt-1 w-full" type="text" name="prenom" :value="old('prenom')" required />
                        <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
                    </div>
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <x-input-label for="register_email" :value="__('Email')" />
                    <x-text-input id="register_email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Téléphone -->
                <div class="mt-4">
                    <x-input-label for="tel" :value="__('Téléphone')" />
                    <x-text-input id="tel" class="block mt-1 w-full" type="tel" name="tel" :value="old('tel')" required />
                    <x-input-error :messages="$errors->get('tel')" class="mt-2" />
                </div>

                <!-- Adresse -->
                <div class="mt-4">
                    <x-input-label for="adresse" :value="__('Adresse de livraison')" />
                    <textarea id="adresse" name="adresse" rows="2"
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('adresse') }}</textarea>
                    <x-input-error :messages="$errors->get('adresse')" class="mt-2" />
                </div>

                <!-- Mot de passe -->
                <div class="mt-4">
                    <x-input-label for="register_password" :value="__('Mot de passe')" />
                    <x-text-input id="register_password" class="block mt-1 w-full" type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirmation -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Rôle caché : toujours client à l'inscription -->
                <input type="hidden" name="role" value="client">

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="w-full justify-center btn-primary">
                        <i class="fas fa-user-plus"></i> {{ __('Créer mon compte') }}
                    </x-primary-button>
                </div>

                <p class="text-xs text-center text-gray-500 mt-4">
                    <i class="fas fa-shield-alt"></i> Vos données médicales sont sécurisées
                </p>
            </form>
        </div>
    </div>

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const tabs = document.querySelectorAll('.auth-tab');

            function activateTab(tabId) {
                tabs.forEach(tab => tab.classList.remove('active'));
                loginForm.classList.remove('active');
                registerForm.classList.remove('active');

                if (tabId === 'login') {
                    document.querySelector('.auth-tab[data-tab="login"]').classList.add('active');
                    loginForm.classList.add('active');
                } else {
                    document.querySelector('.auth-tab[data-tab="register"]').classList.add('active');
                    registerForm.classList.add('active');
                }
            }

            if (window.location.pathname.includes('/register')) {
                activateTab('register');
            } else {
                activateTab('login');
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    const tabId = this.getAttribute('data-tab');
                    window.history.pushState({}, '', tabId === 'login' ? '/login' : '/register');
                    activateTab(tabId);
                });
            });

            // Si erreurs de register → ouvrir onglet register
            @if ($errors->any() && old('role') === 'client')
                activateTab('register');
            @endif
        });
    </script>
</x-guest-layout>