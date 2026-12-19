<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Penyewaan - CampRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0d10] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#15191e] border-b border-[#292e35]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="{{ route('dashboard') }}" class="text-2xl font-bold">
                CAMP<span class="text-green-500">RENT</span>
            </a>

            <div class="flex gap-8 text-gray-400">
                <a href="{{ route('customer.peralatan.index') }}" class="hover:text-green-500">Katalog</a>

                <a href="{{ route('customer.paket.index') }}" class="text-green-500">Paket Penyewaan</a>

                <a href="{{ route('dashboard') }}" class="hover:text-green-500">Dashboard</a>
            </div>

        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">
                Paket <span class="text-green-500">Penyewaan</span>
            </h1>

            <p class="text-gray-400 mt-2">
                Pilih paket penyewaan perlengkapan camping sesuai kebutuhanmu.
            </p>
        </div>

        <!-- Daftar Paket -->
        {{-- <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"> --}}

        {{-- @forelse ($pakets as $paket)

                <div
                    class="bg-[#171b20] border border-[#292e35]
                    rounded-xl p-6 hover:border-green-600 transition">

                    <span class="bg-green-700 text-white text-xs px-3 py-1 rounded">
                        PAKET PENYEWAAN
                    </span>

                    <h2 class="text-xl font-bold mt-5">
                        {{ $paket->nama_paket }}
                    </h2>

                    <div class="mt-5">
                        <p class="text-gray-500 text-sm">Harga Paket</p>

                        <p class="text-2xl font-bold text-green-500 mt-1">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm">
                            / {{ $paket->lama_sewa }} hari
                        </p>
                    </div>

                    <div class="border-t border-[#343a42] mt-5 pt-5">

                        <p class="font-semibold mb-3">
                            Peralatan dalam Paket
                        </p>

                        <div class="space-y-2">

                            @forelse ($paket->daftarPeralatan as $peralatan)
                                <div class="flex justify-between text-sm text-gray-400">
                                    <span>{{ $peralatan->nama_peralatan }}</span>
                                    <span class="text-green-500">✓</span>
                                </div>

                            @empty

                                <p class="text-gray-500 text-sm">
                                    Belum ada peralatan.
                                </p>
                            @endforelse --}}



        {{-- </div> --}}


        <!-- Daftar Paket -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">

            @forelse ($pakets as $paket)

                <a href="{{ route('customer.paket.sewa', $paket->id) }}"
                    class="group flex flex-col h-full bg-[#171b20] border border-[#292e35]
            rounded-xl p-6 hover:border-green-600
            hover:-translate-y-1 transition duration-300">

                    <!-- Label -->
                    <div>
                        <span class="bg-green-700 text-white text-xs px-3 py-1 rounded">
                            PAKET PENYEWAAN
                        </span>
                    </div>

                    <!-- Nama Paket -->
                    <h2 class="text-xl font-bold mt-5 group-hover:text-green-500 transition">
                        {{ $paket->nama_paket }}
                    </h2>

                    <!-- Harga -->
                    <div class="mt-5">
                        <p class="text-gray-500 text-sm">Harga Paket</p>

                        <p class="text-2xl font-bold text-green-500 mt-1">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm">
                            / {{ $paket->lama_sewa }} hari
                        </p>
                    </div>

                    <!-- Daftar Peralatan -->
                    <div class="border-t border-[#343a42] mt-5 pt-5 flex-grow">

                        <p class="font-semibold mb-3">
                            Peralatan dalam Paket
                        </p>

                        <div class="space-y-2">

                            @forelse ($paket->daftarPeralatan as $peralatan)
                                <div class="flex justify-between items-center text-sm text-gray-400">
                                    <span>{{ $peralatan->nama_peralatan }}</span>
                                    <span class="text-green-500">✓</span>
                                </div>

                            @empty

                                <p class="text-gray-500 text-sm">
                                    Belum ada peralatan.
                                </p>
                            @endforelse

                        </div>
                    </div>

                    <!-- Tombol Sewa -->
                    <div
                        class="text-center bg-green-600 group-hover:bg-green-700
                text-white font-semibold py-3 rounded-lg mt-6 transition">
                        Sewa Sekarang →
                    </div>

                </a>

            @empty

                <div
                    class="col-span-full text-center py-16
            bg-[#171b20] border border-[#292e35] rounded-xl">

                    <p class="text-gray-400">
                        Belum ada paket penyewaan yang tersedia.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- Pagination -->
        <div class="mt-8">
            {{ $pakets->links() }}
        </div>

        <a href="{{ route('dashboard') }}" class="inline-block mt-8 text-green-500 hover:text-green-400">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>

</html>
