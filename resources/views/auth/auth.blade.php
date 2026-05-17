<x-guest-layout>
    <style>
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
            color: #6b7280;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            background: none;
            border: none;
            font-size: 1rem;
        }
        .auth-tab.active {
            color: #4f46e5;
            border-bottom-color: #4f46e5;
        }
        .auth-tab:hover:not(.active) {
            color: #374151;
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
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .grid-cols-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        @media (max-width: 640px) {
            .grid-cols-2 { grid-template-columns: 1fr; gap: 0; }
        }
    </style>

    <div>
        <!-- Onglets -->
        <div class="auth-tabs">
            <button type="button" class="auth-tab active" data-tab="login">
                Connexion
            </button>
            <button type="button" class="auth-tab" data-tab="register">
                Inscription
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
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                        {{ __('Mot de passe oublié ?') }}
                    </a>
                    <x-primary-button>
                        {{ __('Se connecter') }}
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
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('adresse') }}</textarea>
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
                    <x-primary-button class="w-full justify-center">
                        {{ __('Créer mon compte') }}
                    </x-primary-button>
                </div>

                <p class="text-xs text-center text-gray-500 mt-4">
                    En créant un compte, vous acceptez nos conditions générales d'utilisation
                </p>
            </form>
        </div>
    </div>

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