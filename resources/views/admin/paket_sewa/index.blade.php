
<x-layouts.admin title="Paket Penyewaan">

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-white">
                    Paket Penyewaan
                </h2>
                <p class="text-gray-500 mt-1">
                    Kelola paket penyewaan peralatan outdoor.
                </p>
            </div>

            <a href="{{ route('admin.paket.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition text-center">
                + Tambah Paket Sewa
            </a>
        </div>
    </x-slot>

    <div class="bg-[#242424] rounded-xl shadow-sm border border-white/10 p-6">

        {{-- Alert --}}
        @if (session('success'))
            <div class="mb-5 p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pencarian --}}
        <form action="{{ route('admin.paket.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3 mb-6">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama paket..."
                   class="flex-1 bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-2.5 outline-none focus:ring-2 focus:ring-red-600">

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg transition">
                    Cari
                </button>

                <a href="{{ route('admin.paket.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2">

                <thead>
                    <tr class="bg-[#333333] text-gray-300 text-sm">
                        <th class="p-4 rounded-l-lg">No</th>
                        <th class="p-4">Nama Paket</th>
                        <th class="p-4">Peralatan</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Lama Sewa</th>
                        <th class="p-4 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pakets as $index => $paket)
                        <tr class="bg-[#333333] hover:bg-[#404040] transition text-sm">

                            <td class="p-4 text-gray-400 rounded-l-lg">
                                {{ $pakets->firstItem() + $index }}
                            </td>

                            <td class="p-4 font-semibold text-white">
                                {{ $paket->nama_paket }}
                            </td>

                            <td class="p-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($paket->peralatan_id ?? [] as $id)
                                        @php
                                            $peralatan = \App\Models\Peralatan::find($id);
                                        @endphp

                                        @if ($peralatan)
                                            <span class="inline-block bg-[#071B2B] text-blue-300 px-2 py-1 rounded text-xs">
                                                {{ $peralatan->nama_peralatan }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <td class="p-4 text-gray-300">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </td>

                            <td class="p-4 text-gray-300">
                                {{ $paket->lama_sewa }} Hari
                            </td>

                            <td class="p-4 rounded-r-lg">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('admin.paket.edit', $paket->id) }}"
                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-2 rounded-lg text-xs transition">
                                        Edit
                                    </a>

                                    <a href="{{ route('admin.paket.show', $paket->id) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs transition">
                                        Detail
                                    </a>

                                    <form action="{{ route('admin.paket.destroy', $paket->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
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
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                Data paket penyewaan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($pakets->hasPages())
            <div class="mt-6">
                {{ $pakets->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="inline-block mt-6 text-red-500 hover:text-red-400 hover:underline transition">
        ← Kembali ke Dashboard
    </a>

</x-layouts.admin>
