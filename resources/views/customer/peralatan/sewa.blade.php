<x-layouts.customer title="Sewa Peralatan - CampRent">

    {{-- Navbar Customer --}}
    <x-customer.navbar-dashboard />

    <main class="max-w-5xl mx-auto px-6 py-10">

        {{-- Tombol Kembali --}}
        <a href="{{ route('customer.peralatan.index') }}"
            class="inline-flex items-center gap-2 text-green-500 hover:text-green-400 text-sm font-medium transition">
            ← Kembali ke Katalog Peralatan
        </a>

        {{-- Judul --}}
        <div class="mt-8 mb-8">
            <span class="text-green-500 text-sm font-semibold tracking-wider uppercase">
                Formulir Penyewaan
            </span>

            <h1 class="text-3xl font-bold text-white mt-2">
                Sewa <span class="text-green-500">Peralatan</span>
            </h1>

            <p class="text-gray-400 mt-2">
                Lengkapi formulir berikut untuk melakukan penyewaan peralatan.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Informasi Peralatan --}}
            <div class="bg-[#1b2027] border border-white/10 rounded-2xl p-6">

                <h2 class="text-xl font-bold text-white mb-5">
                    Informasi Peralatan
                </h2>

                {{-- Gambar --}}
                <div class="h-64 bg-white rounded-xl overflow-hidden mb-5">

                    @if ($peralatan->gambar)
                        <img src="{{ asset('storage/' . $peralatan->gambar) }}" alt="{{ $peralatan->nama_peralatan }}"
                            class="w-full h-full object-contain p-4">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-500">
                            Gambar belum tersedia
                        </div>
                    @endif

                </div>

                <h3 class="text-xl font-bold text-white">
                    {{ $peralatan->nama_peralatan }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Kode: {{ $peralatan->kode_peralatan }}
                </p>

                <p class="text-sm text-gray-400 mt-3">
                    Kategori: {{ $peralatan->kategori->name ?? 'Umum' }}
                </p>

                <p class="text-sm text-gray-400 mt-2">
                    Kondisi: {{ $peralatan->kondisi }}
                </p>

                <p class="text-sm text-gray-400 mt-2">
                    Stok tersedia: {{ $peralatan->stok }}
                </p>

                <div class="border-t border-white/10 mt-5 pt-5">
                    <p class="text-sm text-gray-400">
                        Harga Sewa
                    </p>

                    <p class="text-2xl font-bold text-green-500 mt-1">
                        Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                        <span class="text-sm text-gray-400 font-normal">/ hari</span>
                    </p>
                </div>

            </div>

            {{-- Form Penyewaan --}}
            <div class="bg-[#1b2027] border border-white/10 rounded-2xl p-6">

                <h2 class="text-xl font-bold text-white mb-6">
                    Data Penyewaan
                </h2>

                <form action="{{ route('customer.peralatan.sewa.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="peralatan_id" value="{{ $peralatan->id }}">

                    {{-- Nama Penyewa --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Nama Penyewa
                        </label>

                        <input type="text" name="nama_pelanggan"
                            value="{{ old('nama_pelanggan', auth()->user()->name) }}" required
                            class="w-full bg-[#171b20] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-green-500">

                        @error('nama_pelanggan')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Sewa --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Tanggal Sewa
                        </label>

                        <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa') }}"
                            min="{{ date('Y-m-d') }}" required
                            class="w-full bg-[#171b20] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-green-500">

                        @error('tanggal_sewa')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Lama Sewa --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Lama Penyewaan (Hari)
                        </label>

                        <input type="number" name="lama_sewa" value="{{ old('lama_sewa', 1) }}" min="1"
                            required
                            class="w-full bg-[#171b20] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-green-500">

                        @error('lama_sewa')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jumlah Peralatan --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Jumlah Peralatan
                        </label>

                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1"
                            max="{{ $peralatan->stok }}" required
                            class="w-full bg-[#171b20] border border-white/10 rounded-lg px-4 py-3 text-white outline-none focus:border-green-500">

                        @error('jumlah')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-600 text-white font-semibold py-3.5 rounded-xl transition mt-3">
                        Konfirmasi Penyewaan →
                    </button>

                    <p class="text-xs text-gray-500 text-center mt-4">
                        Periksa kembali data penyewaan sebelum melakukan konfirmasi.
                    </p>

                </form>

            </div>

        </div>

        {{-- Footer --}}
        <footer class="border-t border-white/10 mt-16 pt-6 pb-6 text-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} CampRent. Temukan Petualanganmu.
            </p>
        </footer>

    </main>

</x-layouts.customer>
