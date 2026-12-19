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

                <a href="{{ route('customer.paket.index') }}"
                    class="text-sm text-gray-300 transition hover:text-emerald-400">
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

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-4 text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-4 text-red-400">
                {{ session('error') }}
            </div>
        @endif

        {{-- Statistik --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-2xl border border-white/10 bg-[#14181d] p-6">
                <p class="text-sm text-gray-400">Total Transaksi</p>
                <h2 class="mt-3 text-3xl font-bold">
                    {{ $transaksis->total() }}
                </h2>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#14181d] p-6">
                <p class="text-sm text-gray-400">Menunggu Konfirmasi</p>
                <h2 class="mt-3 text-3xl font-bold text-yellow-400">
                    {{ \App\Models\TransaksiPenyewaan::where('user_id', auth()->id())->where('status', 'Menunggu')->count() }}
                </h2>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#14181d] p-6">
                <p class="text-sm text-gray-400">Penyewaan Berhasil</p>
                <h2 class="mt-3 text-3xl font-bold text-emerald-400">
                    {{ \App\Models\TransaksiPenyewaan::where('user_id', auth()->id())->where('status', 'Berhasil')->count() }}
                </h2>
            </div>

        </div>

        {{-- Tabel Riwayat --}}
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-[#14181d]">

            <div class="border-b border-white/10 px-6 py-5">
                <h2 class="text-lg font-semibold">Daftar Transaksi</h2>
                <p class="mt-1 text-sm text-gray-400">
                    Daftar transaksi penyewaan yang pernah kamu lakukan.
                </p>
            </div>

            @forelse ($transaksis as $transaksi)
                @if ($loop->first)
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">
                            <thead class="bg-white/5 text-gray-400">
                                <tr>
                                    <th class="px-6 py-4">No</th>
                                    <th class="px-6 py-4">Nama Paket</th>
                                    <th class="px-6 py-4">Tanggal Sewa</th>
                                    <th class="px-6 py-4">Tanggal Kembali</th>
                                    <th class="px-6 py-4">Durasi</th>
                                    <th class="px-6 py-4">Total Biaya</th>
                                    <th class="px-6 py-4">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-white/5">
                @endif

                <tr class="transition hover:bg-white/[0.03]">
                    <td class="px-6 py-5 text-gray-400">
                        {{ $transaksis->firstItem() + $loop->index }}
                    </td>

                    <td class="px-6 py-5 font-semibold text-white">
                        {{ $transaksi->nama_paket }}
                    </td>

                    <td class="px-6 py-5 text-gray-300">
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_sewa)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-5 text-gray-300">
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_kembali)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-5 text-gray-300">
                        {{ $transaksi->lama_sewa }} Hari
                    </td>

                    <td class="px-6 py-5 font-semibold text-emerald-400">
                        Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-5">
                        @php
                            $statusClass = match (strtolower($transaksi->status)) {
                                'menunggu' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                'berhasil' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                'ditolak' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                'selesai' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                default => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
                            };
                        @endphp

                        <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                            {{ $transaksi->status }}
                        </span>
                    </td>
                </tr>

                @if ($loop->last)
                    </tbody>
                    </table>
        </div>
        @endif
    @empty
        <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-white/5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>

            <h3 class="text-lg font-semibold">
                Belum Ada Riwayat Penyewaan
            </h3>

            <p class="mt-2 text-sm text-gray-400">
                Kamu belum melakukan transaksi penyewaan paket.
            </p>

            <a href="{{ route('customer.paket.index') }}"
                class="mt-6 inline-flex rounded-xl bg-emerald-500 px-6 py-3 text-sm font-semibold text-black transition hover:bg-emerald-400">
                Jelajahi Paket
            </a>
        </div>
        @endforelse

        </div>

        {{-- Pagination --}}
        @if ($transaksis->hasPages())
            <div class="mt-6">
                {{ $transaksis->links() }}
            </div>
        @endif

    </main>

</body>

</html>
```
