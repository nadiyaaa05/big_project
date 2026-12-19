
<x-layouts.admin title="Data Transaksi Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Data Transaksi Penyewaan
            </h2>
            <p class="text-gray-500 mt-1">
                Kelola transaksi penyewaan peralatan outdoor dari customer.
            </p>
        </div>
    </x-slot>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Transaksi --}}
    <div class="bg-[#242424] border border-white/10 rounded-xl shadow-sm overflow-hidden">

        <div class="p-6 border-b border-white/10">
            <h3 class="text-lg font-bold text-white">
                Daftar Transaksi Customer
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Berikut merupakan seluruh data transaksi penyewaan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">

                <thead class="bg-[#333333] text-gray-300 text-sm">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Nama Pelanggan</th>
                        <th class="p-4">Nama Paket</th>
                        <th class="p-4">Tanggal Sewa</th>
                        <th class="p-4">Tanggal Kembali</th>
                        <th class="p-4">Lama Sewa</th>
                        <th class="p-4">Harga / Hari</th>
                        <th class="p-4">Total Biaya</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5">

                    @forelse ($transaksi as $item)
                        <tr class="hover:bg-[#333333] transition text-sm">

                            <td class="p-4 text-gray-400">
                                {{ $transaksi->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4 font-medium text-white">
                                {{ $item->nama_pelanggan }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $item->nama_paket }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ \Carbon\Carbon::parse($item->tanggal_sewa)->format('d-m-Y') }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $item->lama_sewa }} Hari
                            </td>

                            <td class="p-4 text-gray-300">
                                Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}
                            </td>

                            <td class="p-4 font-semibold text-white">
                                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                @if ($item->status == 'Menunggu')
                                    <span class="inline-block bg-yellow-500/10 text-yellow-400 px-3 py-1 rounded-full text-xs font-semibold">
                                        Menunggu
                                    </span>
                                @elseif ($item->status == 'Berlangsung')
                                    <span class="inline-block bg-blue-500/10 text-blue-400 px-3 py-1 rounded-full text-xs font-semibold">
                                        Berlangsung
                                    </span>
                                @elseif ($item->status == 'Selesai')
                                    <span class="inline-block bg-green-500/10 text-green-400 px-3 py-1 rounded-full text-xs font-semibold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-block bg-gray-500/10 text-gray-400 px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('transaksi-penyewaan.edit', $item->id) }}"
                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-2 rounded-lg text-xs transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('transaksi-penyewaan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="p-8 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <p>Data transaksi penyewaan belum tersedia.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($transaksi->hasPages())
            <div class="p-5 border-t border-white/10">
                {{ $transaksi->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

</x-layouts.admin>
