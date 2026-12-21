<x-layouts.admin title="Dashboard Admin">

    <x-slot name="header">
        <x-admin.page-header title="Dashboard Admin" breadcrumb="Admin" :user="auth()->user()" />
    </x-slot>

    {{-- Menu Pengelolaan --}}
    <div>

        <div class="flex items-center justify-between mb-5">

            <div>
                <h3 class="text-lg font-bold text-white">
                    Menu Pengelolaan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola seluruh data sistem rental outdoor.
                </p>
            </div>

            <span class="hidden sm:inline-block text-xs text-gray-500">
                MANAGEMENT
            </span>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Kategori Peralatan --}}
            <a href="{{ route('admin.kategori.index') }}"
                class="group bg-[#242424] border border-white/10 rounded-xl p-6
                hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1
                hover:shadow-lg hover:shadow-red-950/20 transition duration-300">

                <div class="flex items-center justify-between mb-5">
                    <div
                        class="w-12 h-12 rounded-xl bg-red-500/10
                        flex items-center justify-center text-2xl
                        group-hover:bg-red-600 transition">
                        📂
                    </div>

                    <span class="text-gray-600 group-hover:text-red-500">
                        ↗
                    </span>
                </div>

                <h4 class="font-bold text-white text-base group-hover:text-red-400">
                    Kategori Peralatan
                </h4>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola kategori dan pengelompokan peralatan outdoor.
                </p>

                <div class="mt-5 flex items-center gap-2 text-xs text-red-500 font-semibold">
                    Kelola Kategori →
                </div>

            </a>

            {{-- Data Peralatan --}}
            <a href="{{ route('admin.peralatan.index') }}"
                class="group bg-[#242424] border border-white/10 rounded-xl p-6
                hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1
                transition duration-300">

                <div class="flex items-center justify-between mb-5">
                    <div
                        class="w-12 h-12 rounded-xl bg-red-500/10
                        flex items-center justify-center text-2xl">
                        🎒
                    </div>

                    <span class="text-gray-600">↗</span>
                </div>

                <h4 class="font-bold text-white text-base group-hover:text-red-400">
                    Data Peralatan
                </h4>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola inventaris, stok, kondisi, dan harga sewa.
                </p>

                <div class="mt-5 text-xs text-red-500 font-semibold">
                    Kelola Peralatan →
                </div>

            </a>

            {{-- Paket Penyewaan --}}
            <a href="{{ route('paket.index') }}"
                class="group bg-[#242424] border border-white/10 rounded-xl p-6
                hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1
                transition duration-300">

                <div class="flex items-center justify-between mb-5">
                    <div
                        class="w-12 h-12 rounded-xl bg-red-500/10
                        flex items-center justify-center text-2xl">
                        🏕️
                    </div>

                    <span class="text-gray-600">↗</span>
                </div>

                <h4 class="font-bold text-white text-base group-hover:text-red-400">
                    Paket Penyewaan
                </h4>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola paket perlengkapan outdoor untuk pelanggan.
                </p>

                <div class="mt-5 text-xs text-red-500 font-semibold">
                    Kelola Paket →
                </div>

            </a>

            {{-- Transaksi Penyewaan --}}
            <a href="{{ route('admin.transaksi-penyewaan.index') }}"
                class="group bg-[#242424] border border-white/10 rounded-xl p-6
                hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1
                transition duration-300">

                <div class="flex items-center justify-between mb-5">
                    <div
                        class="w-12 h-12 rounded-xl bg-red-500/10
                        flex items-center justify-center text-2xl">
                        📝
                    </div>

                    <span class="text-gray-600">↗</span>
                </div>

                <h4 class="font-bold text-white text-base group-hover:text-red-400">
                    Transaksi Penyewaan
                </h4>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    Kelola pemesanan, pengembalian, dan transaksi.
                </p>

                <div class="mt-5 text-xs text-red-500 font-semibold">
                    Kelola Transaksi →
                </div>

            </a>

        </div>

    </div>

</x-layouts.admin>
