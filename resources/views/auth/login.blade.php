<x-guest-layout>

    {{-- BACKGROUND --}}
    <div class="min-h-screen flex items-center justify-center 
        bg-gradient-to-br from-pink-100 via-rose-50 to-purple-100">

        {{-- CARD --}}
        <div class="w-full max-w-md bg-white/80 backdrop-blur-md 
            shadow-2xl rounded-3xl p-8 border border-pink-100">

            {{-- 🌸 LOGO BUNGA (REPLACE LOGO LARAVEL) --}}
            <div class="flex justify-center mb-4 text-5xl">
                🌸
            </div>

            {{-- HEADER --}}
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold 
                    bg-gradient-to-r from-pink-500 to-purple-500 
                    bg-clip-text text-transparent">
                    Flower Shop
                </h1>

                <p class="text-gray-400 text-sm mt-1">
                    Silakan login untuk melanjutkan 🌷
                </p>
            </div>

            {{-- STATUS --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- EMAIL --}}
                <div>
                    <x-input-label for="email" :value="__('Email')" />

                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required autofocus />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- PASSWORD --}}
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />

                    <x-text-input id="password"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                        type="password"
                        name="password"
                        required />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- REMEMBER --}}
                <div class="flex items-center justify-between mt-4">

                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember"
                            class="rounded border-pink-300 text-pink-500 focus:ring-pink-400">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs text-pink-400 hover:underline">
                            Lupa password?
                        </a>
                    @endif

                </div>

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full mt-6 py-2 rounded-full 
                    bg-gradient-to-r from-pink-400 to-purple-400 
                    text-white font-semibold shadow-md
                    hover:scale-105 transition">

                    🌷 Login
                </button>

            </form>

            {{-- FOOTER --}}
            <p class="text-center text-xs text-gray-400 mt-6">
                © {{ date('Y') }} Flower Shop Management
            </p>

        </div>
    </div>

</x-guest-layout>