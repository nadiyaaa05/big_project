<x-layouts.customer title="Sewa Paket - CampRent">

    

    <div class="mx-auto max-w-7xl px-6 py-10">

        {{-- Judul --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold">
                Formulir <span class="text-emerald-500">Penyewaan</span>
            </h1>

            <p class="mt-2 text-gray-400">
                Lengkapi informasi penyewaan paket camping pilihanmu.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            {{-- Form Penyewaan --}}
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-white/10 bg-[#171b20] p-6">

                    <h2 class="mb-6 text-xl font-bold text-white">
                        Informasi Penyewaan
                    </h2>

                    @if ($errors->any())
                        <div class="mb-6 rounded-lg border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-400">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customer.paket.sewa.store', $paket->id) }}"
                        method="POST" id="formSewa">
                        @csrf

                        {{-- Paket yang Dipilih --}}
                        <div class="mb-6">
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Paket yang Dipilih
                            </label>

                            <input type="text" value="{{ $paket->nama_paket }}" readonly
                                class="w-full cursor-not-allowed rounded-lg border border-white/10 bg-[#0b0d10] px-4 py-3 text-gray-400">
                        </div>

                        {{-- Tanggal Sewa --}}
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="tanggal_mulai"
                                    class="mb-2 block text-sm font-medium text-gray-300">
                                    Tanggal Mulai Sewa
                                </label>

                                <input type="date" name="tanggal_sewa" id="tanggal_mulai"
                                    value="{{ old('tanggal_sewa') }}"
                                    min="{{ date('Y-m-d') }}" required
                                    class="w-full rounded-lg border border-white/10 bg-[#0b0d10] px-4 py-3 text-white focus:border-emerald-500 focus:outline-none">
                            </div>

                            <div>
                                <label for="tanggal_kembali"
                                    class="mb-2 block text-sm font-medium text-gray-300">
                                    Tanggal Pengembalian
                                </label>

                                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                                    value="{{ old('tanggal_kembali') }}" readonly required
                                    class="w-full cursor-not-allowed rounded-lg border border-white/10 bg-[#0b0d10] px-4 py-3 text-gray-400">
                            </div>

                        </div>

                        {{-- Durasi --}}
                        <div class="mt-6">
                            <label class="mb-2 block text-sm font-medium text-gray-300">
                                Lama Penyewaan
                            </label>

                            <input type="text" value="{{ $paket->lama_sewa }} Hari" readonly
                                class="w-full cursor-not-allowed rounded-lg border border-white/10 bg-[#0b0d10] px-4 py-3 text-gray-400">
                        </div>

                        {{-- Keterangan --}}
                        <div class="mt-6">
                            <label for="keterangan"
                                class="mb-2 block text-sm font-medium text-gray-300">
                                Keterangan (Opsional)
                            </label>

                            <textarea name="keterangan" id="keterangan" rows="4"
                                placeholder="Tambahkan keterangan penyewaan..."
                                class="w-full rounded-lg border border-white/10 bg-[#0b0d10] px-4 py-3 text-white focus:border-emerald-500 focus:outline-none">{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- Tombol --}}
                        <div class="mt-8 flex flex-col gap-4 sm:flex-row">

                            <a href="{{ route('customer.paket.index') }}"
                                class="flex-1 rounded-lg border border-white/10 py-3 text-center font-semibold text-gray-300 transition hover:bg-white/5">
                                Kembali
                            </a>

                            <button type="submit"
                                class="flex-1 rounded-lg bg-emerald-600 py-3 font-semibold text-white transition hover:bg-emerald-700">
                                Konfirmasi Penyewaan →
                            </button>

                        </div>

                    </form>
                </div>
            </div>

            {{-- Ringkasan Paket --}}
            <div>
                <div class="rounded-xl border border-white/10 bg-[#171b20] p-6">

                    <h2 class="mb-6 text-xl font-bold text-white">
                        Ringkasan Paket
                    </h2>

                    <span class="rounded bg-emerald-700 px-3 py-1 text-xs text-white">
                        PAKET PENYEWAAN
                    </span>

                    <h3 class="mt-5 text-2xl font-bold text-white">
                        {{ $paket->nama_paket }}
                    </h3>

                    <div class="mt-5">
                        <p class="text-sm text-gray-500">
                            Harga Paket
                        </p>

                        <p class="mt-1 text-3xl font-bold text-emerald-500">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </p>

                        <p class="text-sm text-gray-400">
                            / {{ $paket->lama_sewa }} hari
                        </p>
                    </div>

                    {{-- Daftar Peralatan --}}
                    <div class="mt-6 border-t border-white/10 pt-5">

                        <h3 class="mb-4 font-semibold text-white">
                            Peralatan dalam Paket
                        </h3>

                        <div class="space-y-3">
                            @forelse ($peralatans as $peralatan)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-400">
                                        {{ $peralatan->nama_peralatan }}
                                    </span>

                                    <span class="text-emerald-500">✓</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Belum ada peralatan.
                                </p>
                            @endforelse
                        </div>

                    </div>

                    {{-- Total Pembayaran --}}
                    <div class="mt-6 border-t border-white/10 pt-5">

                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">
                                Total Pembayaran
                            </span>

                            <span class="text-xl font-bold text-emerald-500">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            Harga sudah termasuk seluruh peralatan dalam paket.
                        </p>

                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- JavaScript Tanggal Pengembalian --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalKembali = document.getElementById('tanggal_kembali');

            const lamaSewa = {{ (int) $paket->lama_sewa }};

            function hitungTanggalKembali() {
                if (!tanggalMulai.value) {
                    tanggalKembali.value = '';
                    return;
                }

                const tanggal = new Date(tanggalMulai.value + 'T00:00:00');
                tanggal.setDate(tanggal.getDate() + lamaSewa);

                const tahun = tanggal.getFullYear();
                const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
                const hari = String(tanggal.getDate()).padStart(2, '0');

                tanggalKembali.value = `${tahun}-${bulan}-${hari}`;
            }

            tanggalMulai.addEventListener('change', hitungTanggalKembali);

            // Menghitung kembali jika form memiliki old input.
            hitungTanggalKembali();
        });
    </script>

</x-layouts.customer>