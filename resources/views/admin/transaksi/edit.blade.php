
<x-layouts.admin title="Update Status Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Update Status Penyewaan
            </h2>
            <p class="text-gray-500 mt-1">
                Admin dapat memperbarui status transaksi penyewaan customer.
            </p>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-5">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="list-disc ml-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-3xl mx-auto bg-[#242424] border border-white/10 rounded-xl p-6 md:p-8">

        <h3 class="text-lg font-bold text-white mb-6">
            Informasi Transaksi
        </h3>

        {{-- Informasi transaksi hanya untuk dilihat --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Nama Pelanggan
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    {{ $transaksi->nama_pelanggan }}
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Nama Paket
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    {{ $transaksi->nama_paket }}
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Tanggal Sewa
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_sewa)->format('d-m-Y') }}
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Tanggal Kembali
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_kembali)->format('d-m-Y') }}
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Harga Sewa per Hari
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    Rp {{ number_format($transaksi->harga_per_hari, 0, ',', '.') }}
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-400 mb-2">
                    Total Biaya
                </label>
                <div class="bg-[#333333] border border-white/10 rounded-lg px-4 py-3 text-white">
                    Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}
                </div>
            </div>

        </div>

        <div class="border-t border-white/10 my-6"></div>

        {{-- Form khusus update status --}}
        <form action="{{ route('transaksi-penyewaan.update', $transaksi->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Status Penyewaan
                </label>

                <select name="status"
                        class="w-full bg-[#333333] border border-white/10 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-green-500"
                        required>

                    <option value="Menunggu"
                        {{ old('status', $transaksi->status) == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Berlangsung"
                        {{ old('status', $transaksi->status) == 'Berlangsung' ? 'selected' : '' }}>
                        Berlangsung
                    </option>

                    <option value="Selesai"
                        {{ old('status', $transaksi->status) == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                </select>

                <p class="text-xs text-gray-500 mt-2">
                    Pilih status terbaru sesuai kondisi penyewaan customer.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">

                <button type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-medium transition">
                    Simpan Status
                </button>

                <a href="{{ route('transaksi-penyewaan.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</x-layouts.admin>
