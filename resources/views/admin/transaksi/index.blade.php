<x-layouts.admin title="Data Transaksi Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-pink-300">
                Data Transaksi Penyewaan
            </h2>
            <p class="text-gray-400 mt-1">
                Kelola transaksi penyewaan peralatan outdoor dari customer.
            </p>
        </div>
    </x-slot>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="bg-pink-500/10 border border-pink-500/20 text-pink-400 p-4 rounded-lg mb-5">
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
            <p class="text-sm text-gray-400 mt-1">
                Kelola transaksi penyewaan paket dan peralatan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px] text-left">

                <thead class="bg-[#333333] text-gray-300 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Nama Penyewaan</th>
                        <th class="px-5 py-4">Tanggal Sewa</th>
                        <th class="px-5 py-4">Tanggal Kembali</th>
                        <th class="px-5 py-4">Durasi</th>
                        <th class="px-5 py-4">Jumlah</th>
                        <th class="px-5 py-4">Total Biaya</th>
                        <th class="px-5 py-4">Metode Pembayaran</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/5">

                    @forelse ($transaksi as $item)
                        @php
                            $isPaket = $item instanceof \App\Models\TransaksiPenyewaan;
                            $jenis = $isPaket ? 'paket' : 'peralatan';

                            $nama = $isPaket
                                ? $item->nama_paket
                                : $item->peralatan->nama_peralatan ?? 'Peralatan tidak tersedia';

                            $statusClass = match (strtolower($item->status)) {
                                'menunggu' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                'berhasil' => 'bg-pink-500/10 text-pink-400 border-pink-500/20',
                                'ditolak' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                'selesai' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                default => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
                            };
                        @endphp

                        <tr class="bg-[#242424] hover:bg-[#2b2b2b] transition">

                            <td class="px-5 py-4 text-gray-400">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-medium text-white">
                                {{ $item->nama_pelanggan }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($isPaket)
                                    <span
                                        class="px-3 py-1 rounded-full text-xs bg-pink-500/10 text-pink-400 border border-pink-500/20">
                                        Paket
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 rounded-full text-xs bg-pink-500/10 text-pink-400 border border-pink-500/20">
                                        Peralatan
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-200 font-medium">
                                {{ $nama }}
                            </td>

                            <td class="px-5 py-4 text-gray-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tanggal_sewa)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-gray-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-gray-300 whitespace-nowrap">
                                {{ $item->lama_sewa }} Hari
                            </td>

                            <td class="px-5 py-4 text-gray-300 whitespace-nowrap">
                                {{ $isPaket ? '-' : $item->jumlah . ' Unit' }}
                            </td>

                            <td class="px-5 py-4 text-pink-400 font-semibold whitespace-nowrap">
                                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-gray-300 whitespace-nowrap">
                                {{ $item->metode_pembayaran }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="inline-block rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            {{-- Tombol Update Status --}}
                            <td class="px-5 py-4">

                                <form
                                    action="{{ route('admin.transaksi.update', [
                                        'jenis' => $jenis,
                                        'id' => $item->id,
                                    ]) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <select name="status"
                                        class="rounded-lg border border-white/10 bg-[#333333] px-3 py-2 text-xs text-white outline-none focus:ring-2 focus:ring-pink-500">

                                        <option value="Menunggu" @selected($item->status == 'Menunggu')>
                                            Menunggu
                                        </option>

                                        <option value="Berhasil" @selected($item->status == 'Berhasil')>
                                            Berhasil
                                        </option>

                                        <option value="Ditolak" @selected($item->status == 'Ditolak')>
                                            Ditolak
                                        </option>

                                        <option value="Selesai" @selected($item->status == 'Selesai')>
                                            Selesai
                                        </option>

                                    </select>

                                    <button type="submit"
                                        class="rounded-lg bg-pink-600 px-3 py-2 text-xs font-semibold text-white hover:bg-pink-700 transition">
                                        Simpan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="py-10 text-center text-gray-400">
                                Belum ada transaksi penyewaan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="inline-flex items-center gap-2 mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
        ← Kembali ke Dashboard
    </a>

</x-layouts.admin>
