<x-layouts.admin title="Detail Paket Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Detail Paket Penyewaan
            </h2>
            <p class="text-gray-500 mt-1">
                Informasi lengkap paket penyewaan <span class="font-semibold">DJD TrckRental</span>
            </p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">

        <div class="bg-[#242424] border border-white/10 rounded-xl shadow-lg p-6 lg:p-8">

            {{-- Nama Paket --}}
            <div class="mb-6">
                <label class="text-gray-500 text-sm">
                    Nama Paket
                </label>

                <h2 class="text-xl font-bold text-white mt-1">
                    {{ $paket->nama_paket }}
                </h2>
            </div>

            <div class="border-t border-white/10 my-6"></div>

            {{-- Daftar Peralatan --}}
            <div class="mb-6">
                <label class="text-gray-500 text-sm">
                    Daftar Peralatan
                </label>

                <div class="flex flex-wrap gap-2 mt-3">

                    @forelse ($paket->peralatan_id ?? [] as $id)
                        @php
                            $peralatan = \App\Models\Peralatan::find($id);
                        @endphp

                        @if ($peralatan)
                            <span
                                class="px-3 py-1 rounded-full text-xs bg-pink-500/10 text-pink-400 border border-pink-500/20">
                                {{ $peralatan->nama_peralatan }}
                            </span>
                        @endif

                    @empty
                        <p class="text-gray-500 text-sm">
                            Belum ada peralatan yang dipilih.
                        </p>
                    @endforelse

                </div>
            </div>

            <div class="border-t border-white/10 my-6"></div>

            {{-- Harga dan Lama Sewa --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <div>
                    <label class="text-gray-500 text-sm">
                        Harga Paket
                    </label>

                    <p class="text-xl font-bold text-pink-400 mt-1">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <label class="text-gray-500 text-sm">
                        Lama Sewa
                    </label>

                    <p class="text-xl font-bold text-white mt-1">
                        {{ $paket->lama_sewa }}
                    </p>
                </div>

            </div>

            <div class="border-t border-white/10 my-6"></div>

            {{-- Keterangan --}}
            <div class="mb-6">
                <label class="text-gray-500 text-sm">
                    Keterangan
                </label>

                <p class="text-gray-300 mt-2 leading-relaxed">
                    {{ $paket->keterangan ?: 'Tidak ada keterangan.' }}
                </p>
            </div>

            <div class="border-t border-white/10 my-6"></div>

            {{-- Waktu --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="text-gray-500 text-sm">
                        Dibuat Pada
                    </label>

                    <p class="text-white mt-1">
                        {{ $paket->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <label class="text-gray-500 text-sm">
                        Terakhir Diperbarui
                    </label>

                    <p class="text-white mt-1">
                        {{ $paket->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="mt-8 pt-5 border-t border-white/10 flex flex-col-reverse sm:flex-row justify-end gap-3">

                <a href="{{ route('admin.paket.index') }}"
                    class="px-5 py-3 rounded-lg border border-white/10 text-gray-300 hover:bg-white/5 transition text-center">
                    Kembali
                </a>

                <a href="{{ route('admin.paket.edit', $paket->id) }}"
                    class="bg-pink-600 hover:bg-pink-900 text-white px-5 py-3 rounded-lg font-semibold transition text-center">
                    Edit Paket
                </a>

            </div>

        </div>

    </div>

</x-layouts.admin>
