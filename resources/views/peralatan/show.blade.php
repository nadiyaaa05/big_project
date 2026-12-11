<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

        <h1 class="text-2xl font-bold mb-6">
            Detail Peralatan
        </h1>

        <div class="space-y-4">

            <p><strong>Kode:</strong>{{ $peralatan->kode_peralatan }}</p>

            <p><strong>Nama:</strong>{{ $peralatan->nama_peralatan }}</p>

            <p><strong>Kategori:</strong>{{ $peralatan->kategori }}</p>

            <p><strong>Harga Sewa:</strong>Rp {{ number_format($peralatan->harga_sewa, ',', '.') }}</p>

            <p><strong>Stok:</strong>{{ $peralatan->stok }}</p>

            <p><strong>Kondisi:</strong>{{ $peralatan->kondisi }}</p>

            <p><strong>Keterangan:</strong>{{ $peralatan->keterangan ?? '.' }}</p>

        </div>

        <a href="{{route('peralatan.index') }}" class="inline-block mt-8 bg-green-800 text-white px-5 py-3 rounded-lg">
            Kembali
        </a>

    </div>
    
</body>
</html>