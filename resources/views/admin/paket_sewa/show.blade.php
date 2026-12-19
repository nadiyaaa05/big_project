<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket Penyewaan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

    <x-admin.navbar :user="$user"></x-admin.navbar>

    <main class="max-w-4xl mx-auto p-6 lg:p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-2xl font-bold text-white">
                    Detail Paket Penyewaan
                </h1>

                <p class="text-gray-400 mt-1">
                    Informasi lengkap paket penyewaan CampRent.
                </p>
            </div>

            <a href="{{ route('paket.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                ← Kembali
            </a>

        </div>

        <!-- Detail -->
        <div class="bg-[#262626] border border-gray-700 rounded-xl shadow-lg p-6">

            <!-- Nama Paket -->
            <div class="mb-6">

                <label class="text-gray-400 text-sm">
                    Nama Paket
                </label>

                <h2 class="text-xl font-bold text-white mt-1">
                    {{ $paket->nama_paket }}
                </h2>

            </div>

            <div class="border-t border-gray-700 my-5"></div>

            <!-- Peralatan -->
            <div class="mb-6">

                <label class="text-gray-400 text-sm">
                    Daftar Peralatan
                </label>

                <div class="flex flex-wrap gap-2 mt-3">

                    @foreach ($paket->peralatan_id ?? [] as $id)
                        @php
                            $peralatan = \App\Models\Peralatan::find($id);
                        @endphp

                        @if ($peralatan)
                            <span class="inline-block bg-[#071B2B] text-white px-2 py-1 rounded mb-1 text-sm text-bold">
                                {{ $peralatan->nama_peralatan }}
                            </span>
                        @endif
                    @endforeach

                </div>

            </div>

            <div class="border-t border-gray-700 my-5"></div>

            <!-- Harga dan Lama Sewa -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <div>
                    <label class="text-gray-400 text-sm">
                        Harga Paket
                    </label>

                    <p class="text-xl font-bold text-green-400 mt-1">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <label class="text-gray-400 text-sm">
                        Lama Sewa
                    </label>

                    <p class="text-xl font-bold text-white mt-1">
                        {{ $paket->lama_sewa }} Hari
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-700 my-5"></div>

            <!-- Keterangan -->
            <div class="mb-6">

                <label class="text-gray-400 text-sm">
                    Keterangan
                </label>

                <p class="text-white mt-2">
                    {{ $paket->keterangan ?? 'Tidak ada keterangan.' }}
                </p>

            </div>

            <div class="border-t border-gray-700 my-5"></div>

            <!-- Waktu -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="text-gray-400 text-sm">
                        Dibuat Pada
                    </label>

                    <p class="text-white mt-1">
                        {{ $paket->created_at->format('d-m-Y H:i') }}
                    </p>
                </div>

                <div>
                    <label class="text-gray-400 text-sm">
                        Terakhir Diperbarui
                    </label>

                    <p class="text-white mt-1">
                        {{ $paket->updated_at->format('d-m-Y H:i') }}
                    </p>
                </div>

            </div>

            <!-- Tombol -->
            <div class="flex gap-3 mt-8">

                <a href="{{ route('paket.edit', $paket->id) }}"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg">
                    Edit Paket
                </a>

                <a href="{{ route('paket.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">
                    Kembali
                </a>

            </div>

        </div>

    </main>

</body>

</html>
