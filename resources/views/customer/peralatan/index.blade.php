<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0b0d10] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#15191e] border-b border-[#292e35] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="{{ route('dashboard') }}" class="text-2xl font-bold">
                <span class="text-white">CAMP</span><span class="text-green-500">RENT</span>
            </a>

            <div class="flex items-center gap-8 text-gray-400">

                <a href="{{ route('customer.peralatan.index') }}" class="text-green-500 font-semibold">
                    Katalog
                </a>

                <a href="{{ route('dashboard') }}" class="hover:text-green-500 transition">
                    Dashboard
                </a>

                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="hover:text-red-400 transition">
                    Keluar
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>

            </div>
        </div>
    </nav>


    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul -->
        <div class="flex justify-between items-center mb-12">

            <div>
                <h1 class="text-4xl font-bold">
                    Katalog <span class="text-green-500">Peralatan</span>
                </h1>

                <p class="text-gray-400 mt-3">
                    Temukan perlengkapan camping terbaik untuk petualangan Anda.
                </p>
            </div>

            <div class="hidden md:block">
                <span class="text-green-500 font-semibold">
                    Jelajahi Peralatan →
                </span>
            </div>

        </div>


        <!-- Pencarian -->
        <div class="flex justify-between items-center mb-8">

            <div>
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <span class="text-yellow-400">🔥</span>
                    Pilihan Peralatan
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Perlengkapan camping yang tersedia untuk disewa.
                </p>
            </div>

            <form action="{{ route('customer.peralatan.index') }}" method="GET" class="flex gap-2">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peralatan..."
                    class="bg-[#1b2027] border border-[#343a42] rounded-lg px-4 py-3 text-white outline-none focus:border-green-500 w-64">

                <button type="submit" class="bg-green-700 hover:bg-green-600 px-5 rounded-lg font-semibold">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('customer.peralatan.index') }}"
                        class="bg-gray-700 hover:bg-gray-600 px-4 py-3 rounded-lg">
                        Reset
                    </a>
                @endif

            </form>

        </div>


        <!-- Grid Produk -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse ($peralatans as $peralatan)
                <div
                    class="bg-[#171b20] border border-[#292e35] rounded-xl overflow-hidden
                    hover:border-green-600 hover:-translate-y-1 transition duration-300">

                    <!-- Gambar -->
                    <div class="h-56 bg-white relative overflow-hidden">

                        @if ($peralatan->gambar)
                            <img src="{{ asset('storage/' . $peralatan->gambar) }}"
                                alt="{{ $peralatan->nama_peralatan }}" class="w-full h-full object-contain p-3">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-gray-400">
                                    Gambar belum tersedia
                                </span>
                            </div>
                        @endif

                        <!-- Label Sewa -->
                        <span
                            class="absolute top-3 left-3 bg-green-600
                            text-white text-xs font-bold px-3 py-1 rounded-md">
                            SEWA
                        </span>

                        <!-- Kategori -->
                        <span
                            class="absolute top-3 right-3 bg-gray-800/90
                            text-white text-xs px-3 py-1 rounded-full">
                            {{ $peralatan->kategori->name ?? 'Umum' }}
                        </span>

                    </div>


                    <!-- Informasi Produk -->
                    <div class="p-5">

                        <p class="text-xs text-gray-500">
                            {{ $peralatan->kode_peralatan }}
                        </p>

                        <h3
                            class="text-lg font-bold mt-2 min-h-[56px]
                            hover:text-green-500 transition">
                            {{ $peralatan->nama_peralatan }}
                        </h3>

                        <p class="text-sm text-gray-400 mt-2 line-clamp-2">
                            {{ $peralatan->keterangan ?? 'Peralatan camping untuk kebutuhan petualangan Anda.' }}
                        </p>


                        <!-- Harga -->
                        <div class="mt-5">

                            <p class="text-xs text-gray-500">
                                Harga sewa
                            </p>

                            <p class="text-xl font-bold text-green-500 mt-1">
                                Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}

                                <span class="text-sm text-gray-400 font-normal">
                                    / hari
                                </span>
                            </p>

                        </div>


                        <!-- Stok dan Kondisi -->
                        <div
                            class="flex justify-between items-center mt-4
                            pt-4 border-t border-[#30353c]">

                            <span class="text-sm text-gray-400">
                                Stok: {{ $peralatan->stok }}
                            </span>

                            <span
                                class="text-xs px-3 py-1 rounded-full
                                {{ strtolower($peralatan->kondisi) == 'baik'
                                    ? 'bg-green-900/50 text-green-400'
                                    : 'bg-yellow-900/50 text-yellow-400' }}">
                                {{ $peralatan->kondisi }}
                            </span>

                        </div>


                        <!-- Tombol Detail -->
                        <a href="{{ route('customer.peralatan.show', $peralatan->id) }}"
                            class="block text-center mt-5 bg-green-700
                            hover:bg-green-600 text-white py-3 rounded-lg
                            font-semibold transition">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            @empty

                <div
                    class="col-span-full text-center py-20
                    bg-[#171b20] rounded-xl border border-[#292e35]">

                    <p class="text-5xl mb-4">🏕️</p>

                    <h3 class="text-xl font-bold text-gray-300">
                        Peralatan Tidak Ditemukan
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Belum ada peralatan yang tersedia atau sesuai pencarian.
                    </p>

                </div>
            @endforelse

        </div>


        <!-- Pagination -->
        <div class="mt-10">
            {{ $peralatans->links() }}
        </div>


        <!-- Footer -->
        <div class="border-t border-[#292e35] mt-16 pt-6 pb-6 text-center">

            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} CampRent. Temukan Petualanganmu.
            </p>

        </div>

    </main>

</body>

</html>
