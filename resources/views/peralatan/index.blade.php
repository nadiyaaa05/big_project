<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Data Peralatan
                </h1>
                <p class="text-gray-500 mt-1">
                    Kelola inventaris peralatan camping.
                </p>
            </div>

            <a href="{{ route('peralatan.create') }}"
                class="bg-green-800 text-white px-5 py-3 rounded-lg">
                + Tambah Peralatan
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pencarian -->
        <div class="bg-white p-5 rounded-xl shadow mb-5">

            <form action="{{ route('peralatan.index') }}" method="GET"
                class="flex gap-3">

                <input type="text" name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode atau nama peralatan..."
                    class="border rounded-lg px-4 py-3 flex-1">

                <button type="submit"
                    class="bg-green-800 text-white px-5 rounded-lg">
                    Cari
                </button>

                <a href="{{ route('peralatan.index') }}"
                    class="bg-gray-500 text-white px-5 py-3 rounded-lg">
                    Reset
                </a>

            </form>

        </div>

        <!-- Tabel -->
        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-green-900 text-white">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Peralatan</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga Sewa</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Kondisi</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($peralatans as $peralatan)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">
                                {{ $peralatans->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4">
                                {{ $peralatan->kode_peralatan }}
                            </td>

                            <td class="p-4">
                                {{ $peralatan->nama_peralatan }}
                            </td>

                            <td class="p-4">
                                {{ $peralatan->kategori }}
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                {{ $peralatan->stok }}
                            </td>

                            <td class="p-4">
                                {{ $peralatan->kondisi }}
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('peralatan.show', $peralatan->id) }}"
                                        class="bg-blue-500 text-white px-3 py-2 rounded">
                                        Detail
                                    </a>

                                    <a href="{{ route('peralatan.edit', $peralatan->id) }}"
                                        class="bg-yellow-500 text-white px-3 py-2 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('peralatan.destroy', $peralatan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-2 rounded">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">
                                Data peralatan belum tersedia.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            <div class="p-5">
                {{ $peralatans->links() }}
            </div>

        </div>

        <div class="mt-5">
            <a href="{{ route('dashboard') }}"
                class="text-green-800 font-medium">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>

</body>
</html>