<x-layouts.admin title="Detail Peralatan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Detail Peralatan
            </h2>
            <p class="text-gray-500 mt-1">
                Informasi lengkap mengenai peralatan DJD TrckRental.
            </p>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-[#242424] border border-white/10 p-6 lg:p-8 rounded-xl shadow">

            <div class="mb-6 pb-5 border-b border-white/10">
                <h3 class="text-lg font-bold text-white">
                    Informasi Peralatan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Detail data inventaris peralatan.
                </p>
            </div>

            @if ($peralatan->gambar)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $peralatan->gambar) }}" alt="{{ $peralatan->nama_peralatan }}"
                        class="w-full h-64 object-cover rounded-lg border border-white/10">
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-gray-500 mb-1">Kode Peralatan</p>
                    <p class="text-white font-medium">
                        {{ $peralatan->kode_peralatan }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Nama Peralatan</p>
                    <p class="text-white font-medium">
                        {{ $peralatan->nama_peralatan }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Kategori</p>
                    <p class="text-white font-medium">
                        {{ $peralatan->kategori->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Harga Sewa</p>
                    <p class="text-white font-medium">
                        Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Stok</p>
                    <p class="text-white font-medium">
                        {{ $peralatan->stok }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Kondisi</p>
                    <span
                        class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                        {{ strtolower($peralatan->kondisi) == 'baik'
                            ? 'bg-pink-500/10 text-pink-400'
                            : 'bg-yellow-500/10 text-yellow-400' }}">
                        {{ $peralatan->kondisi }}
                    </span>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500 mb-1">Keterangan</p>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $peralatan->keterangan ?: 'Tidak ada keterangan.' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 pt-5 border-t border-white/10 flex justify-end gap-3">

                <a href="{{ route('admin.peralatan.index') }}"
                    class="px-5 py-3 rounded-lg border border-white/10 text-gray-300 hover:bg-white/5 transition">
                    Kembali
                </a>

                <a href="{{ route('admin.peralatan.edit', $peralatan->id) }}"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg font-semibold transition">
                    Edit Peralatan
                </a>

            </div>

        </div>
    </div>

</x-layouts.admin>
