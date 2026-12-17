<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Document</title>
</head>

<body>

    <div class="container mx-auto px-4 py-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold">Tambah Paket Penyewaan</h1>
            <p class="text-gray-500">Masukkan informasi paket penyewaan baru.</p>
        </div>

        <div class="rounded-xl border bg-white p-6">
            <form action="{{ route('paket.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="mb-2 block font-medium">Nama Paket</label>
                    <input type="text" name="nama_paket" value="{{ old('nama_paket') }}"
                        placeholder="Masukkan nama paket" class="w-full rounded-lg border px-4 py-2">

                    @error('nama_paket')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <div class="mb-4">
                    <label class="mb-2 block font-medium">
                        Pilih Peralatan
                    </label>

                    <div id="peralatan-container">

                        <div class="flex gap-2 mb-2 item-peralatan">
                            <select name="peralatan_id[]" class="w-full rounded-lg border px-4 py-2" required>

                                <option value="">Pilih Peralatan</option>

                                @foreach ($peralatans as $peralatan)
                                    <option value="{{ $peralatan->id }}">
                                        {{ $peralatan->nama_peralatan }}
                                    </option>
                                @endforeach

                            </select>

                            <button type="button" onclick="hapusPeralatan(this)"
                                class="bg-red-500 text-white px-4 rounded-lg">
                                Hapus
                            </button>
                        </div>

                    </div>

                    <button type="button" onclick="tambahPeralatan()"
                        class="mt-2 bg-blue-500 text-white px-4 py-2 rounded-lg">
                        + Tambah Peralatan
                    </button>

                    @error('peralatan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                <div class="mb-4">
                    <label class="mb-2 block font-medium">Harga Paket</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" step="0.01"
                        placeholder="Masukkan harga paket" class="w-full rounded-lg border px-4 py-2">

                    @error('harga')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="mb-2 block font-medium">Lama Sewa (Hari)</label>
                    <input type="number" name="lama_sewa" value="{{ old('lama_sewa') }}" min="1"
                        placeholder="Contoh: 3" class="w-full rounded-lg border px-4 py-2">

                    @error('lama_sewa')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                        Simpan
                    </button>

                    <a href="{{ route('paket.index') }}" class="rounded-lg bg-gray-200 px-5 py-2 text-gray-700">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>

    <script>
        function tambahPeralatan() {
            const container = document.getElementById('peralatan-container');

            const item = document.createElement('div');

            item.className = 'flex gap-2 mb-2 item-peralatan';

            item.innerHTML = `
        <select name="peralatan_id[]"
            class="w-full rounded-lg border px-4 py-2" required>

            <option value="">Pilih Peralatan</option>

            @foreach ($peralatans as $peralatan)
                <option value="{{ $peralatan->id }}">
                    {{ $peralatan->nama_peralatan }}
                </option>
            @endforeach

        </select>

        <button type="button"
            onclick="hapusPeralatan(this)"
            class="bg-red-500 text-white px-4 rounded-lg">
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
