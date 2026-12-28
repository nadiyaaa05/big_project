<x-layouts.admin title="Data Peralatan">

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">

            <div>
                <h2 class="text-2xl font-bold text-pink-300">
                    Data Peralatan
                </h2>

                <p class="text-gray-400 mt-1">
                    Kelola inventaris peralatan camping.
                </p>
            </div>

            <a href="{{ route('admin.peralatan.create') }}"
                class="inline-flex items-center justify-center bg-white/10
                hover:bg-pink-700 text-white px-5 py-3 rounded-lg text-sm font-semibold transition">
                + Tambah Peralatan
            </a>

        </div>
    </x-slot>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-pink-500/10 border border-pink-500/20 text-pink-400 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    {{-- Konten Utama --}}
    <div class="bg-[#1c1c1c] border border-white/10 rounded-xl p-5 lg:p-6">

        {{-- Pencarian --}}
        <form action="{{ route('admin.peralatan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">

            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari kode atau nama peralatan..."
                class="flex-1 bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500">

            <button type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg font-medium transition">
                Cari
            </button>

            <a href="{{ route('admin.peralatan.index') }}"
                class="bg-[#333333] hover:bg-[#404040] text-gray-200 px-5 py-3 rounded-lg text-center transition">
                Reset
            </a>

        </form>

        {{-- Grid Peralatan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

            @forelse ($peralatans as $peralatan)
                <div
                    class="group bg-[#242424] border border-white/10 rounded-xl overflow-hidden hover:border-pink-500/60 hover:-translate-y-1 hover:shadow-lg hover:shadow-pink-950/20 transition duration-300">

                    {{-- Gambar --}}
                    <div class="h-52 bg-[#171717] flex items-center justify-center overflow-hidden">

                        @if ($peralatan->gambar)
                            <img src="{{ asset('storage/' . $peralatan->gambar) }}"
                                alt="{{ $peralatan->nama_peralatan }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="flex flex-col items-center gap-2 text-gray-500">
                                <span class="text-sm">
                                    Gambar belum tersedia
                                </span>
                            </div>
                        @endif

                    </div>

                    {{-- Informasi Peralatan --}}
                    <div class="p-5">

                        {{-- Kategori --}}
                        <p class="text-sm text-pink-400 font-medium">
                            {{ $peralatan->kategori->name ?? 'Tanpa Kategori' }}
                        </p>

                        {{-- Nama Peralatan --}}
                        <h3 class="text-lg font-bold text-white mt-1 line-clamp-1">
                            {{ $peralatan->nama_peralatan }}
                        </h3>

                        {{-- Kode Peralatan --}}
                        <p class="text-sm text-gray-400 mt-1">
                            Kode: {{ $peralatan->kode_peralatan }}
                        </p>

                        {{-- Harga Sewa --}}
                        <p class="text-xl font-bold text-pink-400 mt-4">
                            Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}

                            <span class="text-sm font-normal text-gray-400">
                                / hari
                            </span>
                        </p>

                        {{-- Stok dan Kondisi --}}
                        <div class="flex justify-between items-center text-sm mt-4 pt-3 border-t border-white/10">

                            <span class="text-gray-400">
                                Stok:
                                <span class="text-white font-semibold">
                                    {{ $peralatan->stok }}
                                </span>
                            </span>

                            <span
                                class="px-2.5 py-1 rounded-md text-xs font-medium
                                {{ strtolower($peralatan->kondisi) == 'baik'
                                    ? 'bg-pink-500/10 text-pink-400'
                                    : 'bg-yellow-500/10 text-yellow-400' }}">
                                {{ $peralatan->kondisi }}
                            </span>

                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex gap-2 mt-5">

                            {{-- Detail --}}
                            <a href="{{ route('admin.peralatan.show', $peralatan->id) }}"
                                class="flex-1 text-center bg-white/10 hover:bg-pink-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition">
                                Detail
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('admin.peralatan.edit', $peralatan->id) }}"
                                class="flex-1 text-center bg-pink-600 hover:bg-pink-900 text-white px-2 py-2 rounded-lg text-sm font-medium transition">
                                Edit
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.peralatan.destroy', $peralatan->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-white/10 hover:bg-pink-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full bg-[#242424] border border-white/10 rounded-xl p-10 text-center">

                    <div class="text-5xl mb-3">
                        🎒
                    </div>

                    <h3 class="text-white font-semibold">
                        Data Peralatan Belum Tersedia
                    </h3>

                    <p class="text-gray-400 text-sm mt-2">
                        Silakan tambahkan data peralatan terlebih dahulu.
                    </p>

                </div>
            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($peralatans->hasPages())
            <div class="mt-8 pt-5 border-t border-white/10">
                {{ $peralatans->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

    {{-- Kembali ke Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
        class="inline-flex items-center gap-2 mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
        ← Kembali ke Dashboard
    </a>

</x-layouts.admin>
