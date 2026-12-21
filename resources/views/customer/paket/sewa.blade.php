<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Paket - DJDTrck Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0b0d10] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#15191e] border-b border-[#292e35]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="{{ route('landing') }}" class="text-2xl font-bold">
                DJDTrck<span class="text-green-500">RENTAL</span>
            </a>

            <div class="flex gap-8 text-gray-400">
                <a href="{{ route('customer.peralatan.index') }}" class="hover:text-green-500">Katalog</a>

                <a href="{{ route('customer.paket.index') }}" class="text-green-500">Paket Penyewaan</a>

                <a href="{{ route('landing') }}" class="hover:text-green-500">Dashboard</a>
            </div>

        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">
                Formulir <span class="text-green-500">Penyewaan</span>
            </h1>

            <p class="text-gray-400 mt-2">
                Lengkapi informasi penyewaan paket camping pilihanmu.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Form Penyewaan -->
            <div class="lg:col-span-2">

                <div class="bg-[#171b20] border border-[#292e35] rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-6">
                        Informasi Penyewaan
                    </h2>

                    <form action="{{ route('customer.paket.sewa.store', $paket->id) }}" method="POST" id="formSewa">

                        @csrf

                        {{-- <input type="hidden" name="paket_id" value="{{ $paket->id }}"> --}}

                        <!-- Nama Paket -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Paket yang Dipilih
                            </label>

                            <input type="text" value="{{ $paket->nama_paket }}" readonly
                                class="w-full bg-[#0b0d10] border border-[#343a42]
                                rounded-lg px-4 py-3 text-gray-400 cursor-not-allowed">
                        </div>

                        <!-- Tanggal Sewa -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Tanggal Mulai Sewa
                                </label>

                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" min="{{ date('Y-m-d') }}"
                                    required
                                    class="w-full bg-[#0b0d10] border border-[#343a42]
                                    rounded-lg px-4 py-3 text-white
                                    focus:border-green-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Tanggal Pengembalian
                                </label>

                                <input type="date" name="tanggal_kembali" id="tanggal_kembali" readonly required
                                    class="w-full bg-[#0b0d10] border border-[#343a42]
                                    rounded-lg px-4 py-3 text-gray-400
                                    cursor-not-allowed">
                            </div>

                        </div>

                        <!-- Durasi -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Lama Penyewaan
                            </label>

                            <input type="text" value="{{ $paket->lama_sewa }} Hari" readonly
                                class="w-full bg-[#0b0d10] border border-[#343a42]
                                rounded-lg px-4 py-3 text-gray-400">
                        </div>

                        <!-- Keterangan -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Keterangan (Opsional)
                            </label>

                            <textarea name="keterangan" rows="4" placeholder="Tambahkan keterangan penyewaan..."
                                class="w-full bg-[#0b0d10] border border-[#343a42]
                                rounded-lg px-4 py-3 text-white
                                focus:border-green-500 focus:outline-none"></textarea>
                        </div>

                        <!-- Tombol -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-8">

                            <a href="{{ route('customer.paket.index') }}"
                                class="flex-1 text-center border border-[#343a42]
                                hover:bg-[#292e35] text-gray-300
                                font-semibold py-3 rounded-lg transition">
                                Kembali
                            </a>

                            <button type="submit"
                                class="flex-1 bg-green-600 hover:bg-green-700
                                text-white font-semibold py-3 rounded-lg transition">
                                Konfirmasi Penyewaan →
                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <!-- Ringkasan Paket -->
            <div>

                <div class="bg-[#171b20] border border-[#292e35] rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-6">
                        Ringkasan Paket
                    </h2>

                    <span class="bg-green-700 text-white text-xs px-3 py-1 rounded">
                        PAKET PENYEWAAN
                    </span>

                    <h3 class="text-2xl font-bold mt-5">
                        {{ $paket->nama_paket }}
                    </h3>

                    <div class="mt-5">
                        <p class="text-gray-500 text-sm">
                            Harga Paket
                        </p>

                        <p class="text-3xl font-bold text-green-500 mt-1">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm">
                            / {{ $paket->lama_sewa }} hari
                        </p>
                    </div>

                    <div class="border-t border-[#343a42] mt-6 pt-5">

                        <h3 class="font-semibold mb-4">
                            Peralatan dalam Paket
                        </h3>

                        <div class="space-y-3">

                            @forelse ($peralatans as $peralatan)
                                <div class="flex justify-between items-center text-sm">

                                    <span class="text-gray-400">
                                        {{ $peralatan->nama_peralatan }}
                                    </span>

                                    <span class="text-green-500">
                                        ✓
                                    </span>

                                </div>

                            @empty

                                <p class="text-gray-500 text-sm">
                                    Belum ada peralatan.
                                </p>
                            @endforelse

                        </div>

                    </div>

                    <div class="border-t border-[#343a42] mt-6 pt-5">

                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">
                                Total Pembayaran
                            </span>

                            <span class="text-xl font-bold text-green-500">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="text-xs text-gray-500 mt-2">
                            Harga sudah termasuk seluruh peralatan dalam paket.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- JavaScript Tanggal Pengembalian -->
    <script>
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalKembali = document.getElementById('tanggal_kembali');

        const lamaSewa = {{ (int) $paket->lama_sewa }};

        tanggalMulai.addEventListener('change', function() {

            if (!this.value) {
                tanggalKembali.value = '';
                return;
            }

            const tanggal = new Date(this.value + 'T00:00:00');

            tanggal.setDate(tanggal.getDate() + lamaSewa);

            const tahun = tanggal.getFullYear();
            const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
            const hari = String(tanggal.getDate()).padStart(2, '0');

            tanggalKembali.value = `${tahun}-${bulan}-${hari}`;
        });
    </script>

</body>

</html>
