<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Shop</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-br from-pink-50 via-rose-50 to-purple-100 min-h-screen">

    {{-- ================= NAVBAR ================= --}}
    <nav class="flex justify-between items-center px-8 py-5 bg-white/70 backdrop-blur-md shadow-md">

        <h1 class="text-2xl font-bold text-pink-500">
            🌸 Flower Shop
        </h1>

        <div class="space-x-3">
            <a href="/login"
               class="text-pink-500 font-semibold hover:underline">
                Login
            </a>

            <a href="/register"
               class="bg-gradient-to-r from-pink-400 to-purple-400 text-white px-4 py-2 rounded-full shadow hover:scale-105 transition">
                Register
            </a>
        </div>

    </nav>

    {{-- ================= HERO ================= --}}
    <section class="text-center mt-20 px-6">

        <div class="text-6xl mb-4 animate-pulse">
            🌷 💐 🌹
        </div>

        <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Selamat Datang di Flower Shop
        </h2>

        <p class="text-gray-600 max-w-2xl mx-auto mb-6">
            Temukan berbagai bunga indah untuk setiap momen spesial Anda.
            Dari hadiah kecil hingga kejutan besar 💖
        </p>

        <a href="/register"
           class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-3 rounded-full shadow-lg hover:scale-105 transition">
            Mulai Sekarang
        </a>

    </section>

    {{-- ================= FEATURE SECTION ================= --}}
    <section class="mt-24 px-8">

        <h3 class="text-2xl font-bold text-center text-gray-800 mb-10">
            ✨ Produk Unggulan
        </h3>

        <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">

            {{-- CARD 1 --}}
            <div class="bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow hover:scale-105 transition text-center">

                <div class="text-5xl mb-3">🌹</div>

                <h4 class="font-bold text-lg">Buket Mawar</h4>
                <p class="text-gray-500 text-sm mt-1">
                    Romantis dan elegan untuk orang tersayang
                </p>

            </div>

            {{-- CARD 2 --}}
            <div class="bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow hover:scale-105 transition text-center">

                <div class="text-5xl mb-3">🌷</div>

                <h4 class="font-bold text-lg">Buket Tulip</h4>
                <p class="text-gray-500 text-sm mt-1">
                    Simpel, segar, dan penuh makna
                </p>

            </div>

            {{-- CARD 3 --}}
            <div class="bg-white/70 backdrop-blur-md p-6 rounded-2xl shadow hover:scale-105 transition text-center">

                <div class="text-5xl mb-3">💐</div>

                <h4 class="font-bold text-lg">Buket Campuran</h4>
                <p class="text-gray-500 text-sm mt-1">
                    Kombinasi bunga cantik penuh warna
                </p>

            </div>

        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="mt-24 text-center py-6 text-gray-500 bg-white/60 backdrop-blur-md">
        © 2026 Flower Shop 🌸 | Made with ❤️
    </footer>

</body>
</html>