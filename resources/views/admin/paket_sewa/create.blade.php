
<x-layouts.admin title="Tambah Paket Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Tambah Paket Penyewaan
            </h2>
            <p class="text-gray-500 mt-1">
                Masukkan informasi paket penyewaan baru.
            </p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-[#242424] border border-white/10 p-6 lg:p-8 rounded-xl shadow">

            <div class="mb-6 pb-5 border-b border-white/10">
                <h3 class="text-lg font-bold text-white">
                    Informasi Paket
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Lengkapi informasi paket dan pilih peralatan yang akan disewakan.
                </p>
            </div>

            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf

                {{-- Nama Paket --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Nama Paket
                    </label>

                    <input type="text"
                           name="nama_paket"
                           value="{{ old('nama_paket') }}"
                           placeholder="Masukkan nama paket"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('nama_paket')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Peralatan --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Pilih Peralatan
                    </label>

                    <div id="peralatan-container" class="space-y-3">

                        <div class="flex gap-2 item-peralatan">
                            <select name="peralatan_id[]"
                                    class="flex-1 min-w-0 bg-[#333333] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600"
                                    required>

                                <option value="">Pilih Peralatan</option>

                                @foreach ($peralatans as $peralatan)
                                    <option value="{{ $peralatan->id }}"
                                        {{ in_array($peralatan->id, old('peralatan_id', [])) ? 'selected' : '' }}>
                                        {{ $peralatan->nama_peralatan }}
                                    </option>
                                @endforeach

                            </select>

                            <button type="button"
                                    onclick="hapusPeralatan(this)"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg transition">
                                Hapus
                            </button>
                        </div>

                        {{-- Pertahankan pilihan setelah validasi gagal --}}
                        @foreach (array_slice(old('peralatan_id', []), 1) as $selectedId)
                            <div class="flex gap-2 item-peralatan">
                                <select name="peralatan_id[]"
                                        class="flex-1 min-w-0 bg-[#333333] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600"
                                        required>

                                    <option value="">Pilih Peralatan</option>

                                    @foreach ($peralatans as $peralatan)
                                        <option value="{{ $peralatan->id }}"
                                            {{ $selectedId == $peralatan->id ? 'selected' : '' }}>
                                            {{ $peralatan->nama_peralatan }}
                                        </option>
                                    @endforeach

                                </select>

                                <button type="button"
                                        onclick="hapusPeralatan(this)"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg transition">
                                    Hapus
                                </button>
                            </div>
                        @endforeach

                    </div>

                    <button type="button"
                            onclick="tambahPeralatan()"
                            class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                        + Tambah Peralatan
                    </button>

                    @error('peralatan_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror

                    @error('peralatan_id.*')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga Paket --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Harga Paket
                    </label>

                    <input type="number"
                           name="harga"
                           value="{{ old('harga') }}"
                           min="0"
                           step="0.01"
                           placeholder="Masukkan harga paket"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('harga')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lama Sewa --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Lama Sewa (Hari)
                    </label>

                    <input type="number"
                           name="lama_sewa"
                           value="{{ old('lama_sewa') }}"
                           min="1"
                           placeholder="Contoh: 3"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('lama_sewa')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="pt-5 border-t border-white/10 flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a href="{{ route('admin.paket.index') }}"
                       class="px-5 py-3 rounded-lg border border-white/10 text-gray-300 hover:bg-white/5 transition text-center">
                        Batal
                    </a>

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg font-semibold transition">
                        Simpan Paket
                    </button>

                </div>

            </form>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        function tambahPeralatan() {
            const container = document.getElementById('peralatan-container');

            const item = document.createElement('div');
            item.className = 'flex gap-2 item-peralatan';

            item.innerHTML = `
                <select name="peralatan_id[]"
                    class="flex-1 min-w-0 bg-[#333333] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600"
                    required>

                    <option value="">Pilih Peralatan</option>

                    @foreach ($peralatans as $peralatan)
                        <option value="{{ $peralatan->id }}">
                            {{ $peralatan->nama_peralatan }}
                        </option>
                    @endforeach

                </select>

                <button type="button"
                    onclick="hapusPeralatan(this)"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg transition">
                    Hapus
                </button>
            `;

            container.appendChild(item);
        }

        function hapusPeralatan(button) {
            const container = document.getElementById('peralatan-container');

            if (container.children.length > 1) {
                button.closest('.item-peralatan').remove();
            } else {
                alert('Minimal harus memilih satu peralatan!');
            }
        }
    </script>

</x-layouts.admin>
