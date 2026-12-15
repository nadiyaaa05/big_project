<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Outdoor Rental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

    <!-- Navbar -->
    <x-admin.navbar :user="$user"></x-admin.navbar>


    <main class="max-w-7xl mx-auto p-6 lg:p-8">

        <!-- Header -->
        <x-admin.page-header title="Dashboard Admin" breadcrumb="Admin" :user="$user"></x-admin.page-header>


        <!-- Statistik -->
        <x-admin.stat-card title="Kategori Peralatan" value="8" icon="📁" description="Tes"></x-admin.stat-card>
        {{-- <x-admin.stat-card title="Data Peralatan" value="8" icon="📁" description="Tes"></x-admin.stat-card> --}}


        <!-- Menu Pengelolaan -->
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

                {{-- <a href="{{ route('peralatan.index') }}"
                    class="block bg-white p-5 rounded-xl shadow-sm border hover:shadow-lg hover:border-green-600 transition duration-200">

                    <div class="text-3xl mb-3">🎒</div>

                    <h4 class="font-semibold text-stone-800">
                        Data Peralatan
                    </h4>

                    <p class="text-sm text-stone-500 mt-2">
                        Kelola inventaris peralatan camping dan outdoor.
                    </p>

                    <div class="mt-4">
                        <span class="bg-green-800 text-white px-4 py-2 rounded-lg text-sm">
                            Kelola Data
                        </span>
                    </div>
                </a> --}}
            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">


                <!-- Kategori Peralatan -->
                <a href="{{ route('kategori.index') }}"
                    class="group bg-[#242424] border border-white/10 rounded-xl p-6 hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1 hover:shadow-lg hover:shadow-red-950/20 transition duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-2xl group-hover:bg-red-600 transition duration-300">
                            📂
                        </div>

                        <span class="text-gray-600 group-hover:text-red-500 transition">
                            ↗
                        </span>

                    </div>

                    <h4 class="font-bold text-white text-base group-hover:text-red-400 transition">
                        Kategori Peralatan
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola kategori dan pengelompokan peralatan outdoor.
                    </p>

                    <div class="mt-5 flex items-center gap-2 text-xs text-red-500 font-semibold">
                        Kelola Kategori
                        <span class="group-hover:translate-x-1 transition">→</span>
                    </div>

                </a>


                <!-- Data Peralatan -->
                <a href="{{ route('peralatan.index') }}"
                    class="group bg-[#242424] border border-white/10 rounded-xl p-6 hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1 hover:shadow-lg hover:shadow-red-950/20 transition duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-2xl group-hover:bg-red-600 transition duration-300">
                            🎒
                        </div>

                        <span class="text-gray-600 group-hover:text-red-500 transition">
                            ↗
                        </span>

                    </div>

                    <h4 class="font-bold text-white text-base group-hover:text-red-400 transition">
                        Data Peralatan
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola inventaris, stok, kondisi, dan harga sewa.
                    </p>

                    <div class="mt-5 flex items-center gap-2 text-xs text-red-500 font-semibold">
                        Kelola Peralatan
                        <span class="group-hover:translate-x-1 transition">→</span>
                    </div>

                </a>


                <!-- Paket Penyewaan -->
                <a href="{{ route('paket-penyewaan.index') }}"
                    class="group bg-[#242424] border border-white/10 rounded-xl p-6 hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1 hover:shadow-lg hover:shadow-red-950/20 transition duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-2xl group-hover:bg-red-600 transition duration-300">
                            🏕️
                        </div>

                        <span class="text-gray-600 group-hover:text-red-500 transition">
                            ↗
                        </span>

                    </div>

                    <h4 class="font-bold text-white text-base group-hover:text-red-400 transition">
                        Paket Penyewaan
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola paket perlengkapan outdoor untuk pelanggan.
                    </p>

                    <div class="mt-5 flex items-center gap-2 text-xs text-red-500 font-semibold">
                        Kelola Paket
                        <span class="group-hover:translate-x-1 transition">→</span>
                    </div>

                </a>


                <!-- Transaksi Penyewaan -->
                <a href="{{ route('transaksi.index') }}"
                    class="group bg-[#242424] border border-white/10 rounded-xl p-6 hover:border-red-500 hover:bg-[#292222] hover:-translate-y-1 hover:shadow-lg hover:shadow-red-950/20 transition duration-300">

                    <div class="flex items-center justify-between mb-5">

                        <div
                            class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center text-2xl group-hover:bg-red-600 transition duration-300">
                            📝
                        </div>

                        <span class="text-gray-600 group-hover:text-red-500 transition">
                            ↗
                        </span>

                    </div>

                    <h4 class="font-bold text-white text-base group-hover:text-red-400 transition">
                        Transaksi Penyewaan
                    </h4>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola pemesanan, pengembalian, dan transaksi.
                    </p>

                    <div class="mt-5 flex items-center gap-2 text-xs text-red-500 font-semibold">
                        Kelola Transaksi
                        <span class="group-hover:translate-x-1 transition">→</span>
                    </div>

                </a>

            </div>

        </div>


        <!-- Footer -->
        <footer
            class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between gap-2 text-xs text-gray-600">

            <p>
                © {{ date('Y') }} Outdoor Rental Management System.
            </p>

            <p>
                Built with Laravel & Tailwind CSS.
            </p>

        </footer>

    </main>

</body>

</html>
