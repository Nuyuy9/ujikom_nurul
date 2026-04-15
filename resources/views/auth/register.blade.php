<x-guest-layout>

    {{-- BACKGROUND --}}
    <div class="min-h-screen flex items-center justify-center 
        bg-gradient-to-br from-pink-100 via-rose-50 to-purple-100">

        {{-- CARD --}}
        <div class="w-full max-w-md bg-white/80 backdrop-blur-md 
            shadow-2xl rounded-3xl p-8 border border-pink-100">

            {{-- HEADER --}}
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold 
                    bg-gradient-to-r from-pink-500 to-purple-500 
                    bg-clip-text text-transparent">
                    🌸 Daftar Akun
                </h1>

                <p class="text-gray-400 text-sm mt-1">
                    Buat akun untuk mulai bekerja 🌷
                </p>
            </div>

            {{-- FORM --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- NAMA --}}
                <div>
                    <x-input-label for="name" :value="__('Nama')" />

                    <x-text-input id="name"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required autofocus />

                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                {{-- EMAIL --}}
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" />

                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required />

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

                {{-- KONFIRMASI PASSWORD --}}
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

                    <x-text-input id="password_confirmation"
                        class="block mt-1 w-full rounded-xl border-pink-200 focus:border-pink-400 focus:ring-pink-300"
                        type="password"
                        name="password_confirmation"
                        required />

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full mt-6 py-2 rounded-full 
                    bg-gradient-to-r from-pink-400 to-purple-400 
                    text-white font-semibold shadow-md
                    hover:scale-105 transition">

                    🌷 Daftar
                </button>

                {{-- LINK LOGIN --}}
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}"
                        class="text-sm text-pink-400 hover:underline">
                        Sudah punya akun? Login
                    </a>
                </div>

            </form>

            {{-- FOOTER --}}
            <p class="text-center text-xs text-gray-400 mt-6">
                © {{ date('Y') }} Flower Shop Management
            </p>

        </div>
    </div>

</x-guest-layout>