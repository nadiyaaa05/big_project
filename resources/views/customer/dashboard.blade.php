<x-layouts.customer title="Dashboard Customer - CampRent">

    {{-- Navbar Dashboard --}}
    <x-customer.navbar-dashboard />

    <main class="max-w-7xl mx-auto p-6">

        {{-- Sambutan --}}
        <section class="bg-[#222222] border border-[#333333]
            text-white p-8 rounded-2xl mb-8">

            <h2 class="text-2xl font-bold">
                Halo, {{ auth()->user()->name }}! 👋
            </h2>

            <p class="mt-2 text-gray-400">
                Selamat datang di CampRent.
                Temukan perlengkapan outdoor terbaik untuk petualanganmu.
            </p>

            <p class="mt-4 text-sm text-green-500">
                Siap untuk petualangan berikutnya?
            </p>
        </section>

        {{-- Menu Customer --}}
        <h3 class="text-xl font-bold text-white mb-5">
            Menu Utama
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            {{-- Katalog Peralatan --}}
            <a href="{{ route('customer.peralatan.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-green-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-green-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110 transition">
                    🎒
                </div>

                <h4 class="font-bold text-lg text-white group-hover:text-green-500 transition">
                    Katalog Peralatan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Temukan berbagai perlengkapan outdoor
                    yang tersedia untuk disewa.
                </p>
            </a>

            {{-- Paket Penyewaan --}}
            <a href="{{ route('customer.paket.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-green-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-green-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110 transition">
                    🏕️
                </div>

                <h4 class="font-bold text-lg text-white group-hover:text-green-500 transition">
                    Paket Penyewaan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Pilih paket perlengkapan outdoor
                    sesuai kebutuhanmu.
                </p>
            </a>

            {{-- Riwayat Penyewaan --}}
            <a href="{{ route('customer.riwayat.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-green-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-green-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110 transition">
                    📋
                </div>

                <h4 class="font-bold text-lg text-white group-hover:text-green-500 transition">
                    Riwayat Penyewaan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Lihat riwayat dan status transaksi penyewaanmu.
                </p>
            </a>

        </div>

        {{-- Informasi --}}
        <section class="bg-[#222222] rounded-xl shadow-sm
            border border-[#393939] p-6 mt-8
            hover:border-green-500/50 transition">

            <h3 class="font-bold text-lg text-white mb-2">
                Informasi
            </h3>

            <p class="text-sm text-gray-400">
                Pastikan kamu memeriksa ketersediaan peralatan
                dan tanggal penyewaan sebelum melakukan pemesanan.
            </p>
        </section>

        {{-- Footer --}}
        <footer class="border-t border-[#292929] mt-10 pt-6 pb-3
            flex flex-col sm:flex-row justify-between gap-3">

            <p class="text-xs text-gray-500">
                © {{ date('Y') }} CampRent.
            </p>

            <p class="text-xs text-gray-500">
                Built with Laravel & Tailwind CSS.
            </p>

        </footer>

    </main>

</x-layouts.customer>