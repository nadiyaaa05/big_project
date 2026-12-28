<x-layouts.customer>

    <x-customer.navbar-landing />

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="min-w-2xl justify-self-center">
            <div class="mb-8">
                <span class="text-pink-500 text-sm font-semibold uppercase">
                    Penyewaan Peralatan
                </span>

                <h1 class="text-3xl font-bold mt-2">
                    Form <span class="text-pink-500">Penyewaan</span>
                </h1>

                <p class="text-gray-400 mt-2">
                    Lengkapi informasi penyewaan peralatan berikut.
                </p>
            </div>

            <div class="max-w-2xl mx-auto bg-[#171b20] border border-[#292e35] rounded-xl p-6">

                <h2 class="text-xl font-bold text-pink-500">
                    {{ $peralatan->nama_peralatan }}
                </h2>

                <div class="mt-4">
                    <p class="text-gray-400 text-sm">Harga per Hari</p>
                    <p class="text-2xl font-bold text-pink-500">
                        Rp{{ number_format($peralatan->harga_sewa, 0, ',', '.') }}
                    </p>
                </div>

                <div class="mt-2">
                    <p class="text-gray-400 text-sm">Stok Tersedia</p>
                    <p>{{ $peralatan->stok }} unit</p>
                </div>

                <form action="{{ route('customer.peralatan.sewa.store', $peralatan->id) }}" method="POST"
                    class="mt-6">

                    @csrf

                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium">
                            Tanggal Mulai Sewa
                        </label>

                        <input type="date" name="tanggal_sewa" min="{{ date('Y-m-d') }}"
                            value="{{ old('tanggal_sewa') }}"
                            class="w-full rounded-lg p-3 bg-[#292e35] text-white border border-gray-700" required>

                        @error('tanggal_sewa')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium">
                            Lama Sewa (Hari)
                        </label>

                        <input type="number" name="lama_sewa" min="1" value="{{ old('lama_sewa', 1) }}"
                            class="w-full rounded-lg p-3 bg-[#292e35] text-white border border-gray-700" required>

                        @error('lama_sewa')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium">
                            Jumlah Peralatan
                        </label>

                        <input type="number" name="jumlah" min="1" max="{{ $peralatan->stok }}"
                            value="{{ old('jumlah', 1) }}"
                            class="w-full rounded-lg p-3 bg-[#292e35] text-white border border-gray-700" required>

                        @error('jumlah')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium">
                            Metode Pembayaran
                        </label>

                        <select name="metode_pembayaran"
                            class="w-full rounded-lg p-3 bg-[#292e35] text-white border border-gray-700 focus:border-pink-500 focus:outline-none"
                            required>
                            <option value="">Pilih Metode Pembayaran</option>

                            <option value="Transfer Bank"
                                {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>

                            <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>
                                E-Wallet
                            </option>

                            <option value="Cash" {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>
                                Cash
                            </option>
                        </select>

                        @error('metode_pembayaran')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold py-3 rounded-lg transition">
                        Ajukan Penyewaan
                    </button>

                    <a href="{{ route('customer.peralatan.index') }}"
                        class="inline-block mt-6 text-white-10 hover:text-pink-400 hover:underline transition">
                        ← Kembali ke Katalog
                    </a>

                </form>

            </div>
        </div>
    </main>

</x-layouts.customer>
