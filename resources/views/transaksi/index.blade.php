
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi Penyewaan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-7xl mx-auto">

        <!-- Judul dan Tombol Tambah -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Data Transaksi Penyewaan
                </h1>
                <p class="text-gray-500 mt-1">
                    Kelola data transaksi penyewaan peralatan camping.
                </p>
            </div>

            <a href="{{ route('transaksi-penyewaan.create') }}"
               class="bg-green-800 text-white px-5 py-3 rounded-lg">
                + Tambah Transaksi
            </a>
        </div>

        <!-- Pesan Berhasil -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Transaksi -->
        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-green-900 text-white">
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
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($transaksi as $item)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-4">
                                {{ $item->nama_pelanggan }}
                            </td>

                            <td class="p-4">
                                {{ $item->nama_paket }}
                            </td>

                            <td class="p-4">
                                {{ $item->tanggal_sewa }}
                            </td>

                            <td class="p-4">
                                {{ $item->tanggal_kembali }}
                            </td>

                            <td class="p-4">
                                {{ $item->lama_sewa }} hari
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                            </td>

                            <td class="p-4">
                                @if ($item->status == 'Menunggu')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                        Menunggu
                                    </span>
                                @elseif ($item->status == 'Berlangsung')
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                        Berlangsung
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('transaksi-penyewaan.edit', $item->id) }}"
                                       class="bg-yellow-500 text-white px-3 py-2 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('transaksi-penyewaan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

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
                            <td colspan="10"
                                class="p-6 text-center text-gray-500">
                                Data transaksi penyewaan belum tersedia.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Kembali ke Dashboard -->
        <div class="mt-5">
            <a href="{{ route('dashboard') }}"
               class="text-green-800 font-medium">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>

</body>
</html>
