<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">
    <x-admin.navbar :user="$user"></x-admin.navbar>

    <main class="max-w-7xl mx-auto p-6 lg:p-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-stone-800 text-white">
                    Paket Penyewaan
                </h2>
                <p class="text-stone-500 mt-1">
                    Kelola paket penyewaan.
                </p>
            </div>

            <a href="{{ route('paket.create') }}"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition duration-200">
                + Tambah Paket Sewa
            </a>
        </div>

        <div class="bg-gray rounded-xl shadow-sm border p-6">

            <!-- Pencarian -->
            <form action="#" method="GET" class="flex gap-3 mb-6">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..."
                    class="flex-1 border text-black rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-green-600">

                <button type="submit" class="bg-red-700 text-white px-5 py-2 rounded-lg">
                    Cari
                </button>

                <a href="#" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Reset
                </a>
            </form>

            <!-- Tabel -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-1">

                    <thead class="bg-gray-500">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Nama Paket</th>
                            <th class="p-4">Peralatan</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Lama Sewa</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    @forelse ($pakets as $index => $paket)

                        <tr class="bg-[#333333] hover:bg-[#404040]">

                            <td class="p-4">
                                {{ $pakets->firstItem() + $index }}
                            </td>

                            <td class="p-4 font-semibold">
                                {{ $paket->nama_paket }}
                            </td>

                            <td class="p-4">
                                @foreach ($paket->peralatan_id ?? [] as $id)
                                    @php
                                        $peralatan = \App\Models\Peralatan::find($id);
                                    @endphp

                                    @if ($peralatan)
                                        <span
                                            class="inline-block bg-[#071B2B] text-white px-2 py-1 rounded mb-1 text-sm text-bold">
                                            {{ $peralatan->nama_peralatan }}
                                        </span>
                                    @endif
                                @endforeach
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                {{ $paket->lama_sewa }} Hari
                            </td>

                            <td class="p-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('paket.edit', $paket->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm">
                                        Edit
                                    </a>
                                    <a href="{{ route('paket.show', $paket->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">
                                        Detail
                                    </a>

                                    <form action="{{ route('paket.destroy', $paket->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-400">
                                Data paket penyewaan belum tersedia.
                            </td>
                        </tr>

                    @endforelse
                    <tbody>

                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            {{-- <div class="mt-6">
                {{ $categories->links() }}
            </div> --}}

        </div>
        <a href="{{ route('dashboard') }}" class="inline-block mt-6 text-red-500 hover:underline">
            ← Kembali ke Dashboard
        </a>
    </main>
</body>


</html>
