
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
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

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pencarian -->
        <div class="bg-white p-5 rounded-xl shadow mb-6">
            <form action="{{ route('peralatan.index') }}"
                method="GET"
                class="flex gap-3">

                <input type="text"
                    name="search"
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

        <!-- Grid Peralatan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse ($peralatans as $peralatan)

                <div class="bg-white rounded-xl shadow overflow-hidden">

                    <!-- Gambar -->
                    <div class="h-52 bg-gray-200 flex items-center justify-center">

                        @if ($peralatan->gambar)
                            <img src="{{ asset('storage/' . $peralatan->gambar) }}"
                                alt="{{ $peralatan->nama_peralatan }}"
                                class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400">
                                Gambar belum tersedia
                            </span>
                        @endif

                    </div>

                    <!-- Informasi -->
                    <div class="p-5">

                        <p class="text-sm text-green-800 font-medium">
                            {{ $peralatan->kategori }}
                        </p>

                        <h2 class="text-lg font-bold text-gray-800 mt-1">
                            {{ $peralatan->nama_peralatan }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Kode: {{ $peralatan->kode_peralatan }}
                        </p>

                        <p class="text-xl font-bold text-green-800 mt-3">
                            Rp {{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                            <span class="text-sm font-normal text-gray-500">
                                / hari
                            </span>
                        </p>

                        <div class="flex justify-between text-sm mt-3">
                            <span class="text-gray-600">
                                Stok: {{ $peralatan->stok }}
                            </span>

                            <span class="text-gray-600">
                                {{ $peralatan->kondisi }}
                            </span>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex gap-2 mt-5">

                            <a href="{{ route('peralatan.show', $peralatan->id) }}"
                                class="flex-1 text-center bg-blue-500 text-white px-3 py-2 rounded">
                                Detail
                            </a>

                            <a href="{{ route('peralatan.edit', $peralatan->id) }}"
                                class="flex-1 text-center bg-yellow-500 text-white px-3 py-2 rounded">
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

                    </div>

                </div>

            @empty

                <div class="col-span-full bg-white p-6 rounded-xl text-center text-gray-500">
                    Data peralatan belum tersedia.
                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $peralatans->links() }}
        </div>

        <!-- Dashboard -->
        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
                class="text-green-800 font-medium">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>

</body>
</html>
