<x-layouts.customer title="Riwayat Penyewaan">

    <div class="mx-auto max-w-7xl space-y-10 px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

        {{-- Header --}}
        <div class="mb-4 pt-4">
            <span class="text-pink-500 text-sm font-semibold tracking-wider uppercase">
                Aktivitas Penyewaan
                </p>

                <h1 class="text-3xl font-bold tracking-tight text-white md:text-4xl">
                    Riwayat <span class="text-pink-500">Penyewaan</span>
                </h1>

                <p class="mt-4 text-sm leading-relaxed text-gray-400">
                    Pantau dan periksa status transaksi penyewaan paket maupun peralatan outdoor kamu.
                </p>
        </div>

        <x-alert />

        {{-- Tabel Riwayat --}}
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-[#171a1f]">

            {{-- Header Tabel --}}
            <div
                class="flex flex-col justify-between gap-4 border-b border-white/10 px-6 py-6 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Transaksi
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Informasi seluruh transaksi penyewaan kamu.
                    </p>
                </div>

                <span
                    class="w-fit rounded-lg border border-white/10 bg-white/[0.04] px-4 py-2.5 text-sm text-gray-300 hover:bg-pink-500/10 hover:border-pink-500/40 hover:shadow-lg hover:shadow-pink-900/20 transition duration-300 cursor-pointer">
                    Total:
                    <span class="ml-1 font-bold text-pink-400">
                        {{ $transaksis->count() }} Transaksi
                    </span>
                </span>

            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">

                    <thead class="bg-white/[0.03] text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-5">No</th>
                            <th class="px-6 py-5">Jenis</th>
                            <th class="px-6 py-5">Nama Penyewaan</th>
                            <th class="px-6 py-5">Tanggal Sewa</th>
                            <th class="px-6 py-5">Tanggal Kembali</th>
                            <th class="px-6 py-5">Durasi</th>
                            <th class="px-6 py-5">Jumlah</th>
                            <th class="px-6 py-5">Total Biaya</th>
                            <th class="px-6 py-5">Metode Pembayaran</th>
                            <th class="px-6 py-5">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/[0.06]">

                        @forelse ($transaksis as $item)
                            @php
                                $isPaket = $item instanceof \App\Models\TransaksiPenyewaan;

                                $namaPenyewaan = $isPaket
                                    ? $item->nama_paket
                                    : $item->peralatan->nama_peralatan ?? 'Peralatan tidak tersedia';
                            @endphp

                            <tr class="transition duration-200 hover:bg-white/[0.025]">

                                <td class="px-6 py-5 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-5">
                                    @if ($isPaket)
                                        <span
                                            class="inline-flex rounded-lg border border-purple-500/20 bg-purple-500/10 px-3 py-1.5 text-xs font-semibold text-purple-400">
                                            Paket
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-lg border border-blue-500/20 bg-blue-500/10 px-3 py-1.5 text-xs font-semibold text-blue-400">
                                            Peralatan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 font-semibold text-gray-200">
                                    {{ $namaPenyewaan }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal_sewa)->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-300">
                                    {{ $item->lama_sewa }} Hari
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-300">
                                    {{ $isPaket ? '-' : $item->jumlah . ' Unit' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 font-bold text-pink-400">
                                    Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-300">
                                    {{ $item->metode_pembayaran }}
                                </td>

                                <td class="px-6 py-5">
                                    <x-status-badge :status="$item->status" />
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="px-6 py-16 text-center">

                                    <h3 class="font-semibold text-white">
                                        Belum Ada Transaksi
                                    </h3>

                                    <p class="mt-2 text-sm text-gray-500">
                                        Kamu belum melakukan penyewaan paket atau peralatan.
                                    </p>

                                    <a href="{{ route('customer.paket.index') }}"
                                        class="mt-5 inline-block rounded-xl bg-pink-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-pink-600">
                                        Lihat Paket Penyewaan
                                    </a>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            @if ($transaksis->count() > 0)
                <div class="border-t border-white/10 px-6 py-4">
                    <p class="text-xs text-gray-500">
                        Menampilkan {{ $transaksis->count() }} transaksi penyewaan.
                    </p>
                </div>
            @endif
        </div>
        <a href="{{ route('customer.dashboard') }}"
            class="inline-block mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
            ← Kembali ke Dashboard
        </a>
    </div>


</x-layouts.customer>
