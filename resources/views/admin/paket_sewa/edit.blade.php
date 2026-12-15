<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Penyewaan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

    <x-admin.navbar :user="$user"></x-admin.navbar>

    <main class="max-w-4xl mx-auto p-6 lg:p-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">
                Edit Paket Penyewaan
            </h1>

            <p class="text-gray-400 mt-1">
                Ubah informasi paket penyewaan CampRent.
            </p>
        </div>

        <div class="bg-[#262626] rounded-xl border border-gray-700 p-6">

            <form action="{{ route('paket.update', $paket->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <!-- Nama Paket -->
                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Nama Paket
                    </label>

                    <input type="text"
                        name="nama_paket"
                        value="{{ old('nama_paket', $paket->nama_paket) }}"
                        class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2">

                    @error('nama_paket')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Pilih Peralatan -->
                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Pilih Peralatan
                    </label>

                    @php
                        $selectedPeralatan = old(
                            'peralatan_id',
                            $paket->peralatan_id ?? []
                        );
                    @endphp

                    <div id="peralatan-container">

                        <div class="flex gap-2 mb-2 item-peralatan">

                            <select name="peralatan_id[]"
                                class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2">

                                <option value="">
                                    Pilih Peralatan
                                </option>

                                @foreach ($peralatans as $peralatan)

                                    <option value="{{ $peralatan->id }}"
                                        {{ in_array($peralatan->id, $selectedPeralatan) ? 'selected' : '' }}>

                                        {{ $peralatan->nama_peralatan }}

                                    </option>

                                @endforeach

                            </select>

                            <button type="button"
                                onclick="hapusPeralatan(this)"
                                class="bg-red-600 text-white px-4 rounded-lg">

                                Hapus

                            </button>

                        </div>

                    </div>

                    <button type="button"
                        onclick="tambahPeralatan()"
                        class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

                        + Tambah Peralatan

                    </button>

                    @error('peralatan_id')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    @error('peralatan_id.*')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Harga -->
                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Harga Paket
                    </label>

                    <input type="number"
                        name="harga"
                        value="{{ old('harga', $paket->harga) }}"
                        min="0"
                        step="0.01"
                        class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2">

                    @error('harga')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Lama Sewa -->
                <div class="mb-4">

                    <label class="block mb-2 font-medium">
                        Lama Sewa (Hari)
                    </label>

                    <input type="number"
                        name="lama_sewa"
                        value="{{ old('lama_sewa', $paket->lama_sewa) }}"
                        min="1"
                        class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2">

                    @error('lama_sewa')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Keterangan -->
                <div class="mb-6">

                    <label class="block mb-2 font-medium">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                        rows="3"
                        class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2"
                        placeholder="Masukkan keterangan paket">{{ old('keterangan', $paket->keterangan) }}</textarea>

                    @error('keterangan')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Tombol -->
                <div class="flex gap-3">

                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">

                        Simpan Perubahan

                    </button>

                    <a href="{{ route('paket.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </main>

    <script>
        function tambahPeralatan() {

            const container = document.getElementById('peralatan-container');

            const item = document.createElement('div');

            item.className = 'flex gap-2 mb-2 item-peralatan';

            item.innerHTML = `
                <select name="peralatan_id[]"
                    class="w-full rounded-lg border border-gray-600 bg-[#171717] text-white px-4 py-2">

                    <option value="">Pilih Peralatan</option>

                    @foreach ($peralatans as $peralatan)
                        <option value="{{ $peralatan->id }}">
                            {{ $peralatan->nama_peralatan }}
                        </option>
                    @endforeach

                </select>

                <button type="button"
                    onclick="hapusPeralatan(this)"
                    class="bg-red-600 text-white px-4 rounded-lg">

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

</body>
</html>
