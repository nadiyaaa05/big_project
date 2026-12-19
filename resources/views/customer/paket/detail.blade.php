<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket - DJDtrck Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111111] min-h-screen text-white">

    <nav class="bg-[#080808] border-b border-[#292929] px-6 py-4">
        <h1 class="text-xl font-bold">
            DJDtrck <span class="text-red-500">Rental</span>
        </h1>
    </nav>

    <main class="max-w-5xl mx-auto p-6">

        <a href="{{ route('customer.paket.index') }}" class="text-red-500 hover:text-red-400 text-sm">
            ← Kembali ke Paket Penyewaan
        </a>

        <div class="bg-[#222222] border border-[#393939] rounded-xl p-6 mt-6">

            <h2 class="text-2xl font-bold mb-4">
                {{ $paket->nama_paket }}
            </h2>

            <p class="text-gray-400 mb-4">
                {{ $paket->deskripsi ?? 'Tidak ada deskripsi paket.' }}
            </p>

            <p class="text-red-500 font-bold text-xl">
                Rp {{ number_format($paket->harga, 0, ',', '.') }}
            </p>

        </div>

    </main>

</body>

</html>
