<x-layouts.customer>

    {{-- Navbar Landing Customer --}}
    <x-customer.navbar-landing />

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{-- Judul --}}
        <div class="mb-8">
            <span class="text-pink-500 text-sm font-semibold tracking-wider uppercase">
                Pilih Alat PetualanganMu
            </span>

            <h1 class="text-3xl font-bold mt-2">
                Paket <span class="text-pink-500">Penyewaan</span>
            </h1>

            <p class="text-gray-400 mt-2">
                Pilih paket penyewaan perlengkapan camping sesuai kebutuhanmu.
            </p>
        </div>

        {{-- Daftar Paket --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">

            @forelse ($pakets as $paket)

                <a href="{{ route('customer.paket.sewa', $paket->id) }}"
                    class="group flex flex-col h-full bg-[#171b20] border border-[#292e35]
                    rounded-xl p-6 hover:border-pink-600
                    hover:-translate-y-1 transition duration-300">

                    {{-- Label --}}
                    <div>
                        <span class="bg-pink-700 text-white text-xs px-3 py-1 rounded">
                            PAKET PENYEWAAN
                        </span>
                    </div>

                    {{-- Nama Paket --}}
                    <h2 class="text-xl font-bold mt-5 group-hover:text-pink-500 transition">
                        {{ $paket->nama_paket }}
                    </h2>

                    {{-- Harga --}}
                    <div class="mt-5">
                        <p class="text-gray-500 text-sm">Harga Paket</p>

                        <p class="text-2xl font-bold text-pink-500 mt-1">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm">
                            / {{ $paket->lama_sewa }}
                        </p>
                    </div>

                    {{-- Daftar Peralatan --}}
                    <div class="border-t border-[#343a42] mt-5 pt-5 flex-grow">

                        <p class="font-semibold mb-3">
                            Peralatan dalam Paket
                        </p>

                        <div class="space-y-2">

                            @forelse ($paket->daftarPeralatan as $peralatan)
                                <div class="flex justify-between items-center text-sm text-gray-400">
                                    <span>{{ $peralatan->nama_peralatan }}</span>
                                    <span class="text-pink-500">✓</span>
                                </div>

                            @empty

                                <p class="text-gray-500 text-sm">
                                    Belum ada peralatan.
                                </p>
                            @endforelse

                        </div>
                    </div>

                    {{-- Tombol Sewa --}}
                    <div
                        class="text-center bg-pink-600 group-hover:bg-pink-700
                        text-white font-semibold py-3 rounded-lg mt-6 transition">
                        Sewa Sekarang →
                    </div>

                </a>

            @empty

                <div
                    class="col-span-full text-center py-16
                    bg-[#171b20] border border-[#292e35] rounded-xl">

                    <div class="text-4xl mb-4">🏕️</div>

                    <h3 class="text-xl font-semibold text-white">
                        Belum Ada Paket Penyewaan
                    </h3>

                    <p class="text-gray-400 mt-2">
                        Saat ini belum ada paket penyewaan yang tersedia.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $pakets->links() }}
        </div>

        {{-- Kembali ke Beranda --}}
        <a href="{{ route('landing') }}"
            class="inline-block mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
            ← Kembali ke Beranda
        </a>

    </main>

</x-layouts.customer>
