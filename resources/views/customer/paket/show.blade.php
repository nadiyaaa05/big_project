<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket - CampRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0d10] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#15191e] border-b border-[#292e35]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="{{ route('landing') }}" class="text-2xl font-bold">
                CAMP<span class="text-green-500">RENT</span>
            </a>

            <div class="flex gap-8 text-gray-400">
                <a href="{{ route('customer.peralatan.index') }}" class="hover:text-green-500">Katalog</a>

                <a href="{{ route('customer.paket.index') }}" class="hover:text-green-500">Paket Penyewaan</a>

                <a href="{{ route('customer.dashboard') }}" class="hover:text-green-500">Dashboard</a>
            </div>

        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12">

        <a href="{{ route('customer.paket.index') }}" class="text-green-500 hover:text-green-400">
            ← Kembali ke Paket
        </a>

        <div class="bg-[#171b20] border border-[#292e35]
            rounded-2xl p-8 mt-8">

            <span class="bg-green-700 text-white text-xs px-3 py-1 rounded">
                PAKET PENYEWAAN
            </span>

            <h1 class="text-3xl font-bold mt-5">
                {{ $paket->nama_paket }}
            </h1>

            <!-- Harga -->
            <div class="border-t border-[#343a42] mt-6 pt-6">

                <p class="text-gray-400 text-sm">Harga Paket</p>

                <h2 class="text-3xl font-bold text-green-500 mt-2">
                    Rp {{ number_format($paket->harga, 0, ',', '.') }}

                    <span class="text-sm text-gray-400">
                        / {{ $paket->lama_sewa }} hari
                    </span>
                </h2>

            </div>

            <!-- Peralatan -->
            <div class="mt-8">

                <h2 class="text-xl font-bold mb-4">
                    Daftar Peralatan
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    @forelse ($peralatans as $peralatan)
                        <div
                            class="bg-[#0f1318] border border-[#292e35]
                            rounded-xl p-4 flex gap-4 items-center">

                            <div
                                class="w-20 h-20 bg-white rounded-lg
                                overflow-hidden flex-shrink-0 flex items-center justify-center">

                                @if ($peralatan->gambar)
                                    <img src="{{ asset('storage/' . $peralatan->gambar) }}"
                                        class="w-full h-full object-contain p-2" alt="{{ $peralatan->nama_peralatan }}">
                                @else
                                    <span class="text-gray-400 text-xs">
                                        No Image
                                    </span>
                                @endif

                            </div>

                            <div>
                                <h3 class="font-semibold">
                                    {{ $peralatan->nama_peralatan }}
                                </h3>

                                <p class="text-gray-500 text-sm">
                                    {{ $peralatan->kode_peralatan }}
                                </p>

                                <p class="text-green-500 text-sm mt-1">
                                    Kondisi: {{ $peralatan->kondisi }}
                                </p>
                            </div>

                        </div>

                    @empty

                        <p class="text-gray-400">
                            Belum ada peralatan dalam paket ini.
                        </p>
                    @endforelse

                </div>

            </div>

            <!-- Keterangan -->
            @if ($paket->keterangan)
                <div class="border-t border-[#343a42] mt-8 pt-6">

                    <h2 class="font-bold">Deskripsi Paket</h2>

                    <p class="text-gray-400 mt-2 leading-relaxed">
                        {{ $paket->keterangan }}
                    </p>

                </div>
            @endif

        </div>

    </main>

</body>

</html>
