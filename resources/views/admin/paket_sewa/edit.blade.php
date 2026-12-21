
<x-layouts.admin title="Edit Paket Penyewaan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Edit Paket Penyewaan
            </h2>
            <p class="text-gray-500 mt-1">
                Ubah informasi paket penyewaan CampRent.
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
                    Perbarui nama paket, peralatan, harga, dan durasi sewa.
                </p>
            </div>

            <form action="{{ route('admin.paket.update', $paket->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Nama Paket --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Nama Paket
                    </label>

                    <input type="text"
                           name="nama_paket"
                           value="{{ old('nama_paket', $paket->nama_paket) }}"
                           placeholder="Masukkan nama paket"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('nama_paket')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Peralatan --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Pilih Peralatan
                    </label>

                    @php
                        $selectedPeralatan = old('peralatan_id', $paket->peralatan_id ?? []);

                        if (!is_array($selectedPeralatan)) {
                            $selectedPeralatan = [];
                        }
                    @endphp

                    <div id="peralatan-container" class="space-y-3">

                        @forelse ($selectedPeralatan as $selectedId)
                            <div class="flex gap-2 item-peralatan">

                                <select name="peralatan_id[]"
                                        class="flex-1 min-w-0 bg-[#333333] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600"
                                        required>

                                    <option value="">Pilih Peralatan</option>

                                    @foreach ($peralatans as $peralatan)
                                        <option value="{{ $peralatan->id }}"
                                            {{ $peralatan->id == $selectedId ? 'selected' : '' }}>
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
                        @empty
                            <div class="flex gap-2 item-peralatan">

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

                            </div>
                        @endforelse

                    </div>

                    <button type="button"
                            onclick="tambahPeralatan()"
                            class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                        + Tambah Peralatan
                    </button>

                    @error('peralatan_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    @error('peralatan_id.*')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga Paket --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Harga Paket
                    </label>

                    <input type="number"
                           name="harga"
                           value="{{ old('harga', $paket->harga) }}"
                           min="0"
                           step="0.01"
                           placeholder="Masukkan harga paket"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('harga')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lama Sewa --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Lama Sewa (Hari)
                    </label>

                    <input type="number"
                           name="lama_sewa"
                           value="{{ old('lama_sewa', $paket->lama_sewa) }}"
                           min="1"
                           placeholder="Contoh: 3"
                           class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">

                    @error('lama_sewa')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              rows="3"
                              placeholder="Masukkan keterangan paket"
                              class="w-full bg-[#333333] border border-white/10 text-white placeholder-gray-500 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600">{{ old('keterangan', $paket->keterangan) }}</textarea>

                    @error('keterangan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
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
                        Simpan Perubahan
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
