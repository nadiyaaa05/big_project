@props(['paket'])

<div
    class="group bg-[#242424] border border-white/10 rounded-xl overflow-hidden hover:border-pink-600/60 transition duration-300">

    <div class="h-48 bg-[#333333] flex items-center justify-center overflow-hidden">
        @if (count($paket->peralatan_id ?? []) > 0)
            @php
                $gambarPaket = \App\Models\Peralatan::find($paket->peralatan_id[0]);
            @endphp

            @if ($gambarPaket && $gambarPaket->gambar)
                <img src="{{ asset('storage/' . $gambarPaket->gambar) }}" alt="{{ $paket->nama_paket }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            @else
                <span class="text-gray-500 text-sm">Gambar belum tersedia</span>
            @endif
        @else
            <span class="text-gray-500 text-sm"> Gambar belum tersedia</span>
        @endif
    </div>

    <div class="p-6">

        <span class="text-xs text-pink-400 bg-pink-500/10 px-3 py-1 rounded-full">
            Paket Outdoor
        </span>

        <h3 class="text-xl font-bold text-white mt-4">
            {{ $paket->nama_paket }}
        </h3>

        <p class="text-gray-400 text-sm mt-2">
            Paket perlengkapan outdoor untuk menemani kegiatan petualanganmu.
        </p>

        <div class="border-t border-white/10 mt-5 pt-5">

            <div class="flex justify-between items-center mb-5">
                <div>
                    <p class="text-xs text-gray-500">Harga Paket</p>
                    <p class="text-xl font-bold text-pink-500">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-xs text-gray-500">Durasi</p>
                    <p class="text-sm text-white font-semibold">
                        {{ $paket->lama_sewa }} Hari
                    </p>
                </div>
            </div>

            <a href="{{ route('customer.paket.show', $paket->id) }}"
                class="block text-center w-full bg-pink-700 hover:bg-pink-600 text-white py-3 rounded-lg font-semibold transition">
                Lihat Detail Paket
            </a>

        </div>
    </div>
</div>
