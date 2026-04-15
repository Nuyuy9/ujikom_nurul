<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->user()->hasRole('admin') ? route('admin.index') : route('karyawan.index') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link 
                        :href="auth()->user()->hasRole('admin') ? route('admin.index') : route('karyawan.index')" 
                        :active="request()->routeIs('admin.index') || request()->routeIs('karyawan.index')"
                    >
                        Dashboard
                    </x-nav-link>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:text-gray-800 transition">

                            <!-- Avatar Bulat -->
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                            </div>

                            <span>{{ Auth::user()->name }}</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <!-- LOGOUT -->
                        <x-dropdown-link href="#"
                            onclick="event.preventDefault(); openLogoutModal();">
                            Logout
                        </x-dropdown-link>

                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 text-gray-400 hover:bg-gray-100 rounded-md">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden p-4">

        <p class="font-bold">{{ Auth::user()->name }}</p>

        <button onclick="openLogoutModal()" 
            class="mt-3 text-red-500">
            Logout
        </button>

    </div>
</nav>


<!-- ================= MODAL LOGOUT ================= -->
<div id="logoutModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">

    <!-- BACKDROP -->
    <div onclick="closeLogoutModal()" 
         class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

    <!-- MODAL -->
    <div id="modalBox"
         class="relative bg-white rounded-3xl shadow-xl 
                w-full max-w-sm p-6 text-center
                scale-90 opacity-0 transition-all duration-200">

        <!-- ICON -->
        <div class="flex justify-center mb-3">
            <div class="w-14 h-14 flex items-center justify-center 
                        rounded-full bg-pink-100 text-2xl">
                🌸
            </div>
        </div>

        <!-- TITLE -->
        <h2 class="text-lg font-semibold text-gray-800">
            Logout
        </h2>

        <!-- TEXT -->
        <p class="text-sm text-gray-500 mt-1">
            Yakin ingin keluar?
        </p>

        <!-- BUTTON -->
        <div class="flex gap-3 mt-6">

            <button onclick="closeLogoutModal()"
                class="w-1/2 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 transition text-sm">
                Batal
            </button>

            <button onclick="submitLogout()"
                class="w-1/2 py-2 rounded-xl text-white text-sm
                       bg-gradient-to-r from-pink-400 to-purple-400 
                       hover:opacity-90 transition">
                Logout
            </button>

        </div>

    </div>
</div>

<form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>

<script>
function openLogoutModal() {
    const modal = document.getElementById('logoutModal');
    const box = document.getElementById('modalBox');

    modal.classList.remove('hidden');

    setTimeout(() => {
        box.classList.remove('scale-90','opacity-0');
        box.classList.add('scale-100','opacity-100');
    }, 10);
}

function closeLogoutModal() {
    const modal = document.getElementById('logoutModal');
    const box = document.getElementById('modalBox');

    box.classList.add('scale-90','opacity-0');

    setTimeout(() => {
        modal.classList.add('hidden');
    }, 150);
}

function submitLogout() {
    document.getElementById('logout-form').submit();
}
</script>