<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peralatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0d10] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#15191e] border-b border-[#292e35]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="{{ route('landing') }}" class="text-2xl font-bold">
                DJD<span class="text-pink-500">TrckRental</span>
            </a>

            <div class="flex gap-8 text-gray-400">
                <a href="{{ route('customer.peralatan.index') }}" class="hover:text-pink-500">
                    Katalog
                </a>

                <a href="{{ route('landing') }}" class="hover:text-pink-500">
                    Dashboard
                </a>
            </div>

        </div>
    </nav>

    <!-- Konten -->
    <main class="max-w-5xl mx-auto px-6 py-12">

        <a href="{{ route('customer.peralatan.index') }}"
            class="inline-block mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
            ← Kembali ke Katalog
        </a>

        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-8
            bg-[#171b20] border border-[#292e35] rounded-2xl p-8">

            <!-- Gambar -->
            <div class="bg-white rounded-xl overflow-hidden h-80 flex items-center justify-center">

                @if ($peralatan->gambar)
                    <img src="{{ asset('storage/' . $peralatan->gambar) }}" class="w-full h-full object-contain p-4"
                        alt="{{ $peralatan->nama_peralatan }}">
                @else
                    <span class="text-gray-400">
                        Gambar belum tersedia
                    </span>
                @endif

            </div>

            <!-- Informasi -->
            <div>

                <span class="bg-pink-700 text-white text-xs px-3 py-1 rounded">
                    TERSEDIA
                </span>

                <p class="text-gray-500 text-sm mt-5">
                    {{ $peralatan->kode_peralatan }}
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    {{ $peralatan->nama_peralatan }}
                </h1>

                <p class="text-gray-400 mt-3">
                    kategori: {{ $peralatan->kategori->name ?? '-' }}
                </p>

                <div class="border-t border-[#343a42] mt-6 pt-6">

                    <p class="text-gray-400 text-sm">
                        Harga Sewa
                    </p>

                    <h2 class="text-3xl font-bold text-pink-500 mt-2">
                        Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                        <span class="text-sm text-gray-400">/ hari</span>
                    </h2>

                </div>

                <div class="flex gap-8 mt-6">

                    <div>
                        <p class="text-gray-500 text-sm">Stok</p>
                        <p class="font-bold mt-1">{{ $peralatan->stok }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Kondisi</p>
                        <p class="font-bold mt-1">{{ $peralatan->kondisi }}</p>
                    </div>

                </div>

                <div class="mt-6">
                    <p class="font-semibold">Deskripsi</p>

                    <p class="text-gray-400 mt-2 leading-relaxed">
                        {{ $peralatan->keterangan ?? 'Belum ada keterangan.' }}
                    </p>
                </div>

            </div>

        </div>

        <!-- Navigasi -->
        <div class="flex justify-between mt-8">

            {{-- <a href="{{ route('customer.peralatan.index') }}"
                class="bg-gray-700 hover:bg-gray-600 px-5 py-3 rounded-lg">
                ← Katalog Peralatan
            </a> --}}

            {{-- <a href="{{ route('dashboard') }}" class="bg-pink-700 hover:bg-pink-600 px-5 py-3 rounded-lg">
                Dashboard Customer
            </a> --}}

        </div>

    </main>

</body>

</html>
