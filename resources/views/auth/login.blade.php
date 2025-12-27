<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-blue-600 px-4 py-8">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <div class="mx-auto w-16 h-16 rounded-xl bg-blue-50 flex items-center justify-center">
                <svg class="w-9 h-9 text-blue-600" viewBox="0 0 24 24" fill="none">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 20c0-3.314 3.582-6 8-6s8 2.686 8 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <h1 class="mt-5 text-center text-3xl font-bold text-gray-900">Connexion</h1>
            <p class="mt-1 text-center text-gray-500">Connectez-vous à votre compte</p>

            <x-auth-session-status class="mt-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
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
                            autofocus
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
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
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Remember -->
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-blue-600 hover:underline" href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white hover:bg-blue-700 transition"
                >
                    LOG IN
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
