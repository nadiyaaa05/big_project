<nav class="sticky top-0 z-50 bg-[#171717]/95 backdrop-blur border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex justify-between items-center">

            {{-- Logo --}}
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 bg-green-700 rounded-xl flex items-center justify-center text-2xl">
                    🏕️
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white">CampRent</h1>
                    <p class="text-[10px] tracking-widest text-green-500">
                        OUTDOOR RENTAL
                    </p>
                </div>
            </a>

            {{-- Navigasi Desktop --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ route('landing') }}"
                    class="{{ request()->routeIs('landing') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} text-sm transition">
                    Beranda
                </a>

                <a href="{{ route('paket.index') }}"
                    class="{{ request()->routeIs('paket.*') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} text-sm transition">
                    Paket Penyewaan
                </a>

                <a href="{{ route('customer.peralatan.index') }}"
                    class="{{ request()->routeIs('customer.peralatan.*') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} text-sm transition">
                    Katalog Peralatan
                </a>

                <a href="{{ route('landing') }}#tentang" class="text-gray-300 hover:text-green-400 text-sm transition">
                    Tentang Kami
                </a>
            </div>

            {{-- Tombol Akun --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('customer.dashboard') }}"
                        class="bg-green-700 hover:bg-green-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        <button type="submit"
                            class="bg-green-700 hover:bg-green-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                            logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm transition">
                        Masuk
                    </a>

                    <a href="{{ route('register.index') }}"
                        class="bg-green-700 hover:bg-green-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>

            {{-- Mobile Button --}}
            <button type="button" onclick="document.getElementById('landing-mobile-menu').classList.toggle('hidden')"
                class="md:hidden text-white text-2xl">
                ☰
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="landing-mobile-menu" class="hidden md:hidden pt-5 space-y-4">

            <a href="{{ route('landing') }}"
                class="block {{ request()->routeIs('landing') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} transition">
                Beranda
            </a>

            <a href="{{ route('paket.index') }}"
                class="block {{ request()->routeIs('paket.*') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} transition">
                Paket Penyewaan
            </a>

            <a href="{{ route('customer.peralatan.index') }}"
                class="block {{ request()->routeIs('customer.peralatan.*') ? 'text-green-500 font-semibold' : 'text-gray-300 hover:text-green-400' }} transition">
                Katalog Peralatan
            </a>

            <a href="{{ route('landing') }}#tentang" class="block text-gray-300 hover:text-green-400 transition">
                Tentang Kami
            </a>

            <div class="border-t border-white/10 pt-4 space-y-4">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="block text-green-400 font-semibold">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-300 hover:text-green-400">
                        Masuk
                    </a>

                    <a href="{{ route('register.index') }}" class="block text-green-400 font-semibold">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
