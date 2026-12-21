<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penyewaan - CampRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#0b0d10] text-white">

    {{-- Navbar --}}
    <nav class="border-b border-white/10 bg-[#111418]">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="#" class="text-2xl font-bold text-emerald-400">
                DJDTrck Rental.
            </a>

            <div class="flex items-center gap-6">
                <a href="#" class="text-sm text-gray-300 transition hover:text-emerald-400">
                    Dashboard
                </a>

                <a href="{{ route('paket.index') }}" class="text-sm text-gray-300 transition hover:text-emerald-400">
                    Paket Penyewaan
                </a>

                <a href="{{ route('customer.riwayat.index') }}" class="text-sm font-semibold text-emerald-400">
                    Riwayat Penyewaan
                </a>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="mx-auto max-w-7xl px-6 py-12">

        <div class="mb-10">
            <p class="mb-2 text-sm font-semibold uppercase tracking-widest text-emerald-400">
                Aktivitas Penyewaan
            </p>

            <h1 class="text-3xl font-bold md:text-4xl">
                Riwayat Penyewaan
            </h1>

            <p class="mt-3 text-gray-400">
                Pantau semua transaksi penyewaan peralatan outdoor kamu.
            </p>
        </div>


        {{-- Notifikasi --}}
        @if (session('success'))
            <div
                class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm text-red-400">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-[#17191d]">

            {{-- Header --}}
            <div
                class="flex flex-col justify-between gap-3 border-b border-white/10 px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Transaksi Customer
                    </h2>
                    <p class="mt-1 text-sm text-gray-400">
                        Seluruh data transaksi penyewaan paket dan peralatan.
                    </p>
                </div>

                <div class="rounded-lg border border-white/10 bg-white/5 px-4 py-2 text-sm text-gray-300">
                    Total: <span class="font-bold text-emerald-400">{{ $transaksi->count() }} Transaksi</span>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1150px] text-left text-sm">

                    <thead class="bg-white/[0.04] text-xs uppercase tracking-wider text-gray-400">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">Pelanggan</th>
                            <th class="px-5 py-4">Jenis Penyewaan</th>
                            <th class="px-5 py-4">Nama Penyewaan</th>
                            <th class="px-5 py-4">Tanggal Sewa</th>
                            <th class="px-5 py-4">Tanggal Kembali</th>
                            <th class="px-5 py-4">Durasi</th>
                            <th class="px-5 py-4">Jumlah</th>
                            <th class="px-5 py-4">Total Biaya</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">

                        @forelse ($transaksi as $item)
                            @php
                                $isPaket = $item instanceof \App\Models\TransaksiPenyewaan;

                                $jenis = $isPaket ? 'paket' : 'peralatan';

                                $namaPenyewaan = $isPaket
                                    ? $item->nama_paket
                                    : $item->peralatan->nama_peralatan ?? 'Peralatan tidak tersedia';

                                $statusClass = match (strtolower($item->status)) {
                                    'menunggu' => 'bg-yellow-500/10 text-yellow-400 ring-yellow-500/20',
                                    'berhasil' => 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20',
                                    'ditolak' => 'bg-red-500/10 text-red-400 ring-red-500/20',
                                    'selesai' => 'bg-blue-500/10 text-blue-400 ring-blue-500/20',
                                    default => 'bg-gray-500/10 text-gray-400 ring-gray-500/20',
                                };
                            @endphp

                            <tr class="transition hover:bg-white/[0.025]">

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-white">
                                        {{ $item->nama_pelanggan }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($isPaket)
                                        <span
                                            class="inline-flex items-center rounded-lg bg-purple-500/10 px-3 py-1.5 text-xs font-semibold text-purple-400 ring-1 ring-purple-500/20">
                                            Paket
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-lg bg-blue-500/10 px-3 py-1.5 text-xs font-semibold text-blue-400 ring-1 ring-blue-500/20">
                                            Peralatan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-200">
                                    {{ $namaPenyewaan }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal_sewa)->format('d M Y') }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-300">
                                    {{ $item->lama_sewa }} Hari
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-300">
                                    {{ $isPaket ? '-' : $item->jumlah . ' Unit' }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-emerald-400">
                                    Rp {{ number_format($item->total, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 {{ $statusClass }}">
                                        {{ $item->status }}
                                    </span>
                                </td>

                                {{-- Aksi Ubah Status --}}
                                <td class="px-5 py-4">
                                    <form action="{{ route('admin.transaksi-penyewaan.update', [$jenis, $item->id]) }}"
                                        method="POST" class="flex min-w-[190px] items-center gap-2">
                                        @csrf

                                        <select name="status"
                                            class="w-full rounded-lg border border-white/10 bg-[#22262c] px-3 py-2 text-xs text-white outline-none focus:border-emerald-500">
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
                                            class="rounded-lg bg-emerald-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-600">
                                            Simpan
                                        </button>
                                    </form>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="11" class="px-6 py-16 text-center">
                                    <p class="font-semibold text-gray-300">
                                        Belum Ada Transaksi
                                    </p>
                                    <p class="mt-2 text-sm text-gray-500">
                                        Belum ada customer yang melakukan penyewaan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>


        </tbody>
        </table>
        </div>

        </div>

        {{-- Pagination --}}
        {{-- @if ($transaksis->hasPages())
            <div class="mt-6">
                {{ $transaksis->links() }}
            </div>
        @endif --}}

    </main>

</body>

</html>
```
