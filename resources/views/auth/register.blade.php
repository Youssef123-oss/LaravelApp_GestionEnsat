<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-blue-600 px-4 py-8">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <!-- Icon -->
            <div class="mx-auto w-16 h-16 rounded-xl bg-blue-50 flex items-center justify-center">
                <!-- user card icon -->
                <svg class="w-9 h-9 text-blue-600" viewBox="0 0 24 24" fill="none">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 20c0-3.314 3.582-6 8-6s8 2.686 8 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M7 2h10M7 22h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <h1 class="mt-5 text-center text-3xl font-bold text-gray-900">Inscription</h1>
            <p class="mt-1 text-center text-gray-500">Créez un nouveau compte</p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <!-- user icon -->
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" stroke="currentColor" stroke-width="2"/>
                                <path d="M4 20c0-3.314 3.582-6 8-6s8 2.686 8 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            placeholder="Nom complet"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <!-- mail icon -->
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
                                <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <!-- lock icon -->
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M7 11V8a5 5 0 0110 0v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M6 11h12v9H6v-9z" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Mot de passe"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-12 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />

                        <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-gray-600">
                            <!-- eye icon -->
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" stroke="currentColor" stroke-width="2"/>
                                <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Password confirmation (Breeze requires it) -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M7 11V8a5 5 0 0110 0v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M6 11h12v9H6v-9z" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            placeholder="Confirmer le mot de passe"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="mt-2 w-full rounded-xl bg-blue-600 py-3 font-semibold text-white hover:bg-blue-700 transition"
                >
                    S’inscrire
                </button>

                <!-- Link -->
                <p class="text-center text-sm text-gray-500">
                    Déjà un compte ?
                    <a class="font-semibold text-blue-600 hover:underline" href="{{ route('login') }}">
                        Connectez-vous
                    </a>
                </p>
            </form>
        </div>
    </div>

    <script>
        const btn = document.getElementById('togglePassword');
        const input = document.getElementById('password');

        btn?.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</x-guest-layout>
