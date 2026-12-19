<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Outdoor Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111111] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#080808] border-b border-[#292929]
        text-white px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <h1 class="text-xl font-bold">
            DJDtrck <span class="text-red-500">Rental</span>
        </h1>

        <div class="flex items-center gap-4">

            <!-- Profil Customer -->
            <a href="{{ route('profile.edit') }}"
                class="group flex flex-col items-center justify-center
                text-gray-300 hover:text-red-500 transition duration-300">

                <!-- Ikon Profil -->
                <div
                    class="w-10 h-10 rounded-full bg-[#292929]
                    border border-[#444444] flex items-center justify-center
                    group-hover:bg-red-600 group-hover:border-red-500
                    transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />

                    </svg>
                </div>

                <!-- Nama Customer -->
                <span class="text-xs mt-1 font-medium">
                    {{ $user->name }}
                </span>

            </a>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 px-5 py-2
                    rounded-lg text-sm font-semibold transition duration-300">
                    Logout
                </button>
            </form>

        </div>
    </nav>
    <main class="max-w-7xl mx-auto p-6">

        <section class="bg-[#222222] border border-[#333333]
            text-white p-8 rounded-2xl mb-8">

            <h2 class="text-2xl font-bold">
                Halo, {{ $user->name }}! 👋
            </h2>

            <p class="mt-2 text-gray-400">
                Selamat datang di Outdoor Rental.
                Temukan perlengkapan outdoor terbaik untuk petualanganmu.
            </p>

            <p class="mt-4 text-sm text-red-500">
                Siap untuk petualangan berikutnya?
            </p>
        </section>

        <!-- Menu Customer -->
        <h3 class="text-xl font-bold text-white mb-5">
            Menu Utama
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Katalog Peralatan -->
            <a href="{{ route('customer.peralatan.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-red-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-red-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110
                    transition duration-300">
                    🎒
                </div>

                <h4 class="font-bold text-lg text-white
                    group-hover:text-red-500 transition">
                    Katalog Peralatan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Temukan berbagai perlengkapan outdoor
                    yang tersedia untuk disewa.
                </p>
            </a>

            <!-- Paket Penyewaan -->
            <a href="{{ route('customer.paket.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-red-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-red-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110
                    transition duration-300">
                    🏕️
                </div>

                <h4 class="font-bold text-lg text-white
                    group-hover:text-red-500 transition">
                    Paket Penyewaan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Pilih paket perlengkapan outdoor
                    sesuai kebutuhanmu.
                </p>
            </a>

            <!-- Riwayat Penyewaan -->
            <a href="{{ route('customer.riwayat.index') }}"
                class="group bg-[#222222] rounded-xl p-6
                border border-[#393939] shadow-sm
                hover:border-red-500 hover:-translate-y-2
                hover:shadow-xl hover:shadow-red-500/10
                transition-all duration-300">

                <div class="text-4xl mb-4 group-hover:scale-110
                    transition duration-300">
                    📋
                </div>

                <h4 class="font-bold text-lg text-white
                    group-hover:text-red-500 transition">
                    Riwayat Penyewaan
                </h4>

                <p class="text-sm text-gray-400 mt-2">
                    Lihat riwayat dan status transaksi
                    penyewaanmu.
                </p>
            </a>
        </div>

        <!-- Informasi -->
        <section
            class="bg-[#222222] rounded-xl shadow-sm
            border border-[#393939] p-6 mt-8
            hover:border-red-500/50 transition duration-300">

            <h3 class="font-bold text-lg text-white mb-2">
                Informasi
            </h3>

            <p class="text-sm text-gray-400">
                Pastikan kamu memeriksa ketersediaan peralatan
                dan tanggal penyewaan sebelum melakukan pemesanan.
            </p>
        </section>

        <!-- Footer -->
        <footer
            class="border-t border-[#292929] mt-10 pt-6 pb-3
            flex flex-col sm:flex-row justify-between gap-3">

            <p class="text-xs text-gray-500">
                © 2026 Outdoor Rental Management System.
            </p>

            <p class="text-xs text-gray-500">
                Built with Laravel & Tailwind CSS.
            </p>
        </footer>
    </main>
</body>

</html>
