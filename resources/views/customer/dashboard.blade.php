
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Outdoor Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-green-800 text-white px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Outdoor Rental</h1>

        <div class="flex items-center gap-4">
            <span class="text-sm">{{ $user->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">

        <!-- Sambutan -->
        <section class="bg-green-700 text-white p-8 rounded-2xl mb-8">
            <h2 class="text-2xl font-bold">
                Halo, {{ $user->name }}! 👋
            </h2>

            <p class="mt-2 text-green-100">
                Selamat datang di Outdoor Rental.
                Temukan perlengkapan outdoor terbaik untuk petualanganmu.
            </p>

            <p class="mt-4 text-sm text-green-100">
                Siap untuk petualangan berikutnya?
            </p>
        </section>

        <!-- Menu Customer -->
        <h3 class="text-xl font-bold text-stone-800 mb-5">
            Menu Utama
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <div class="bg-white rounded-xl p-6 shadow-sm border">
                <div class="text-4xl mb-4">🎒</div>
                <h4 class="font-bold text-lg">Katalog Peralatan</h4>
                <p class="text-sm text-stone-500 mt-2">
                    Temukan berbagai perlengkapan outdoor
                    yang tersedia untuk disewa.
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border">
                <div class="text-4xl mb-4">🏕️</div>
                <h4 class="font-bold text-lg">Paket Penyewaan</h4>
                <p class="text-sm text-stone-500 mt-2">
                    Pilih paket perlengkapan outdoor
                    sesuai kebutuhanmu.
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border">
                <div class="text-4xl mb-4">📋</div>
                <h4 class="font-bold text-lg">Riwayat Penyewaan</h4>
                <p class="text-sm text-stone-500 mt-2">
                    Lihat riwayat dan status transaksi
                    penyewaanmu.
                </p>
            </div>

        </div>

        <!-- Informasi -->
        <section class="bg-white rounded-xl shadow-sm border p-6 mt-8">
            <h3 class="font-bold text-lg mb-2">
                Informasi
            </h3>

            <p class="text-sm text-stone-500">
                Pastikan kamu memeriksa ketersediaan peralatan
                dan tanggal penyewaan sebelum melakukan pemesanan.
            </p>
        </section>

    </main>

</body>
</html>
