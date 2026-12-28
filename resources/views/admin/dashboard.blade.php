<x-layouts.admin title="Dashboard Admin">

    <x-slot name="header">
        <x-admin.page-header title="Dashboard Admin" breadcrumb="Admin" :user="auth()->user()" />
    </x-slot>

    <div class="relative">

        {{-- Efek Background Hijau --}}
        <div
            class="absolute -top-20 -left-20 w-72 h-72
            bg-pink-600/5 blur-[100px] rounded-full pointer-events-none">
        </div>

        {{-- Menu Pengelolaan --}}
        <div class="relative">

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h3 class="text-lg font-bold text-white">
                        Menu Pengelolaan
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Kelola seluruh data sistem rental outdoor.
                    </p>
                </div>

                <span class="hidden sm:inline-block text-xs
                    tracking-widest text-gray-500">
                    MANAGEMENT
                </span>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2
                lg:grid-cols-4 gap-5">

                {{-- Kategori Peralatan --}}
                <a href="{{ route('admin.kategori.index') }}"
                    class="group bg-[#1c1c1c] border border-white/10
                    rounded-xl p-6
                    hover:border-pink-500/60
                    hover:bg-[#202820]
                    hover:-translate-y-1
                    hover:shadow-lg hover:shadow-pink-950/20
                    transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl
                            bg-pink-500/15
                            flex items-center justify-center text-2xl
                            group-hover:bg-pink-500/25
                            transition">
                            📂
                        </div>

                        <span class="text-gray-600
                            group-hover:text-pink-400 transition">
                            ↗
                        </span>

                    </div>

                    <h4
                        class="font-bold text-white text-base
                        group-hover:text-pink-400 transition">
                        Kategori Peralatan
                    </h4>

                    <p class="text-sm text-gray-400 mt-2 leading-relaxed">
                        Kelola kategori dan pengelompokan peralatan outdoor.
                    </p>

                    <div
                        class="mt-5 flex items-center gap-2
                        text-xs text-pink-500 font-semibold">
                        Kelola Kategori →
                    </div>

                </a>

                {{-- Data Peralatan --}}
                <a href="{{ route('admin.peralatan.index') }}"
                    class="group bg-[#1c1c1c] border border-white/10
                    rounded-xl p-6
                    hover:border-pink-500/60
                    hover:bg-[#202820]
                    hover:-translate-y-1
                    hover:shadow-lg hover:shadow-pink-950/20
                    transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl
                            bg-pink-500/15
                            flex items-center justify-center text-2xl
                            group-hover:bg-pink-500/25 transition">
                            🎒
                        </div>

                        <span class="text-gray-600
                            group-hover:text-pink-400 transition">
                            ↗
                        </span>

                    </div>

                    <h4
                        class="font-bold text-white text-base
                        group-hover:text-pink-400 transition">
                        Data Peralatan
                    </h4>

                    <p class="text-sm text-gray-400 mt-2 leading-relaxed">
                        Kelola inventaris, stok, kondisi, dan harga sewa.
                    </p>

                    <div class="mt-5 text-xs text-pink-500 font-semibold">
                        Kelola Peralatan →
                    </div>

                </a>

                {{-- Paket Penyewaan --}}
                <a href="{{ route('admin.paket.index') }}"
                    class="group bg-[#1c1c1c] border border-white/10
                    rounded-xl p-6
                    hover:border-pink-500/60
                    hover:bg-[#202820]
                    hover:-translate-y-1
                    hover:shadow-lg hover:shadow-pink-950/20
                    transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl
                            bg-pink-500/15
                            flex items-center justify-center text-2xl
                            group-hover:bg-pink-500/25 transition">
                            🏕️
                        </div>

                        <span class="text-gray-600
                            group-hover:text-pink-400 transition">
                            ↗
                        </span>

                    </div>

                    <h4
                        class="font-bold text-white text-base
                        group-hover:text-pink-400 transition">
                        Paket Penyewaan
                    </h4>

                    <p class="text-sm text-gray-400 mt-2 leading-relaxed">
                        Kelola paket perlengkapan outdoor untuk pelanggan.
                    </p>

                    <div class="mt-5 text-xs text-pink-500 font-semibold">
                        Kelola Paket →
                    </div>

                </a>

                {{-- Transaksi Penyewaan --}}
                <a href="{{ route('admin.transaksi.index') }}"
                    class="group bg-[#1c1c1c] border border-white/10
                    rounded-xl p-6
                    hover:border-pink-500/60
                    hover:bg-[#202820]
                    hover:-translate-y-1
                    hover:shadow-lg hover:shadow-pink-950/20
                    transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl
                            bg-pink-500/15
                            flex items-center justify-center text-2xl
                            group-hover:bg-pink-500/25 transition">
                            📝
                        </div>

                        <span class="text-gray-600
                            group-hover:text-pink-400 transition">
                            ↗
                        </span>

                    </div>

                    <h4
                        class="font-bold text-white text-base
                        group-hover:text-pink-400 transition">
                        Transaksi Penyewaan
                    </h4>

                    <p class="text-sm text-gray-400 mt-2 leading-relaxed">
                        Kelola pemesanan, pengembalian, dan transaksi.
                    </p>

                    <div class="mt-5 text-xs text-pink-500 font-semibold">
                        Kelola Transaksi →
                    </div>

                </a>

            </div>

        </div>

    </div>

</x-layouts.admin>
