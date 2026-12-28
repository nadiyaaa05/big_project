<nav class="sticky top-0 z-50 bg-[#171717]/95 backdrop-blur border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex justify-between items-center">

            {{-- Logo dan Branding DJD --}}
            <div class="flex items-center gap-3">

                {{-- Logo --}}
                <div
                    class="bg-white-20 bg-pink-600 w-11 h-11 rounded-xl
            flex items-center justify-center shadow-lg shadow-pink-900/20">

                    <span class="text-sm font-extrabold text-white tracking-wider">
                        DJD
                    </span>

                </div>

                {{-- Nama Brand --}}
                <div>
                    <h1 class="text-xl font-bold tracking-wide text-white">
                        DJD
                    </h1>

                    <p class="text-xs font-semibold tracking-wider text-pink-500">
                        TRCKRENTAL
                    </p>
                </div>

            </div>

            {{-- Navigasi Desktop --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ route('landing') }}"
                    class="{{ request()->routeIs('landing') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} text-sm transition">
                    Beranda
                </a>

                <a href="{{ route('customer.paket.index') }}"
                    class="{{ request()->routeIs('customer.paket.*') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} text-sm transition">
                    Paket Penyewaan
                </a>

                <a href="{{ route('customer.peralatan.index') }}"
                    class="{{ request()->routeIs('customer.peralatan.*') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} text-sm transition">
                    Katalog Peralatan
                </a>

                <a href="{{ route('landing') }}#tentang" class="text-gray-300 hover:text-pink-400 text-sm transition">
                    Tentang Kami
                </a>
            </div>

            {{-- Tombol Akun --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('customer.dashboard') }}"
                        class="bg-pink-700 hover:bg-pink-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-pink-700 hover:bg-pink-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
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
                class="block {{ request()->routeIs('landing') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} transition">
                Beranda
            </a>

            <a href="#"
                class="block {{ request()->routeIs('paket.*') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} transition">
                Paket Penyewaan
            </a>

            <a href="{{ route('customer.peralatan.index') }}"
                class="block {{ request()->routeIs('customer.peralatan.*') ? 'text-pink-500 font-semibold' : 'text-gray-300 hover:text-pink-400' }} transition">
                Katalog Peralatan
            </a>

            <a href="{{ route('landing') }}#tentang" class="block text-gray-300 hover:text-pink-400 transition">
                Tentang Kami
            </a>

            <div class="border-t border-white/10 pt-4 space-y-4">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="block text-pink-400 font-semibold">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-300 hover:text-pink-400">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="block text-pink-400 font-semibold">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
