
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Tambah Transaksi Penyewaan
            </h1>

            <p class="text-gray-500 mb-6">
                Masukkan data transaksi penyewaan peralatan camping.
            </p>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Tambah Transaksi -->
            <form action="{{ route('transaksi-penyewaan.store') }}"
                  method="POST">

                @csrf

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nama Pelanggan
                    </label>

                    <input type="text"
                           name="nama_pelanggan"
                           value="{{ old('nama_pelanggan') }}"
                           placeholder="Masukkan nama pelanggan"
                           class="w-full border rounded-lg px-4 py-3"
                           required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nama Paket
                    </label>

                    <input type="text"
                           name="nama_paket"
                           value="{{ old('nama_paket') }}"
                           placeholder="Masukkan nama paket penyewaan"
                           class="w-full border rounded-lg px-4 py-3"
                           required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Tanggal Sewa
                        </label>

                        <input type="date"
                               name="tanggal_sewa"
                               value="{{ old('tanggal_sewa') }}"
                               class="w-full border rounded-lg px-4 py-3"
                               required>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Tanggal Kembali
                        </label>

                        <input type="date"
                               name="tanggal_kembali"
                               value="{{ old('tanggal_kembali') }}"
                               class="w-full border rounded-lg px-4 py-3"
                               required>
                    </div>

                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Harga Sewa per Hari (Rp)
                    </label>

                    <input type="number"
                           name="harga_per_hari"
                           value="{{ old('harga_per_hari') }}"
                           placeholder="Contoh: 50000"
                           min="0"
                           step="0.01"
                           class="w-full border rounded-lg px-4 py-3"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-gray-700 mb-2">
                        Status Transaksi
                    </label>

                    <select name="status"
                            class="w-full border rounded-lg px-4 py-3"
                            required>

                        <option value="">-- Pilih Status --</option>

                        <option value="Menunggu"
                            {{ old('status') == 'Menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="Berlangsung"
                            {{ old('status') == 'Berlangsung' ? 'selected' : '' }}>
                            Berlangsung
                        </option>

                        <option value="Selesai"
                            {{ old('status') == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                    </select>
                </div>

                <!-- Tombol -->
                <div class="flex gap-3">

                    <button type="submit"
                            class="bg-green-800 hover:bg-green-900 text-white px-6 py-3 rounded-lg">
                        Simpan Transaksi
                    </button>

                    <a href="{{ route('transaksi-penyewaan.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
