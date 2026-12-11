
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Outdoor Rental</title>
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

        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-stone-800">
                Dashboard Admin
            </h2>

            <p class="text-stone-500 mt-1">
                Selamat datang, {{ $user->name }}!
                Kelola sistem rental peralatan outdoor di sini.
            </p>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <p class="text-sm text-stone-500">Kategori Peralatan</p>
                <h3 class="text-3xl font-bold text-green-700 mt-2">-</h3>
                <p class="text-xs text-stone-400 mt-2">Total kategori</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <p class="text-sm text-stone-500">Data Peralatan</p>
                <h3 class="text-3xl font-bold text-blue-700 mt-2">-</h3>
                <p class="text-xs text-stone-400 mt-2">Total peralatan</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <p class="text-sm text-stone-500">Paket Penyewaan</p>
                <h3 class="text-3xl font-bold text-purple-700 mt-2">-</h3>
                <p class="text-xs text-stone-400 mt-2">Total paket</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <p class="text-sm text-stone-500">Transaksi Penyewaan</p>
                <h3 class="text-3xl font-bold text-orange-600 mt-2">-</h3>
                <p class="text-xs text-stone-400 mt-2">Total transaksi</p>
            </div>

        </div>

        <!-- Menu Pengelolaan -->
        <div class="mt-8">
            <h3 class="text-lg font-bold text-stone-800 mb-4">
                Menu Pengelolaan
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <a href="{{ route('peralatan.index') }}" class="bg-white p-5 rounded-xl hover:shadow-lg hover:border-green-600 border shadow-sm transition duration-200 group">
                <div class="bg-white p-5 rounded-xl">
                    <div class="text-3xl mb-3">📂</div>
                    <h4 class="font-semibold">Kategori Peralatan</h4>
                    <p class="text-sm text-stone-500 mt-2">
                        Kelola kategori peralatan outdoor.
                    </p>
                    
                </div>
            </a>

            <a href="{{ route('peralatan.index') }}" class="bg-white p-5 rounded-xl hover:shadow-lg hover:border-green-600 border shadow-sm transition duration-200 group">
                <div class="bg-white p-5 rounded-xl">
                    <div class="text-3xl mb-3">🎒</div>
                    <h4 class="font-semibold">Data Peralatan</h4>
                    <p class="text-sm text-stone-500 mt-2">
                        Kelola inventaris peralatan.
                    </p>
                </div>
            </a>

            <a href="{{ route('peralatan.index') }}" class="bg-white p-5 rounded-xl hover:shadow-lg hover:border-green-600 border shadow-sm transition duration-200 group">
                <div class="bg-white p-5 rounded-xl">
                    <div class="text-3xl mb-3">🏕️</div>
                    <h4 class="font-semibold">Paket Penyewaan</h4>
                    <p class="text-sm text-stone-500 mt-2">
                        Kelola paket rental outdoor.
                    </p>
                </div>
            </a>
            
            <a href="{{ route('peralatan.index') }}" class="bg-white p-5 rounded-xl hover:shadow-lg hover:border-green-600 border shadow-sm transition duration-200 group">
                <div class="bg-white p-5 rounded-xl">
                    <div class="text-3xl mb-3">📝</div>
                    <h4 class="font-semibold">Transaksi Penyewaan</h4>
                    <p class="text-sm text-stone-500 mt-2">
                        Kelola transaksi penyewaan.
                    </p>
                </div>
            </a>

            </div>
        </div>

    </main>

</body>
</html>
