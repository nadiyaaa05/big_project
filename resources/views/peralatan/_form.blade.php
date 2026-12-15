<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block mb-2 font-medium">Kode Peralatan</label>
        <input type="text" name="kode_peralatan"
            value="{{ old('kode_peralatan', $peralatan->kode_peralatan ?? '') }}"
            class="w-full border rounded-lg p-3" required>
        @error('kode_peralatan')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 font-medium">Nama Peralatan</label>
        <input type="text" name="nama_peralatan"
            value="{{ old('nama_peralatan', $peralatan->nama_peralatan ?? '') }}"
            class="w-full border rounded-lg p-3" required>
        @error('nama_peralatan')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 font-medium">Kategori</label>
        <select name="kategori" class="w-full border rounded-lg p-3" required>
            <option value="">Pilih Kategori</option>
            @foreach (['Tenda', 'Tas Carrier', 'Sleeping Bag', 'Peralatan Masak', 'Aksesoris'] as $kategori)
                <option value="{{ $kategori }}"
                    {{ old('kategori', $peralatan->kategori ?? '') == $kategori ? 'selected' : '' }}>
                    {{ $kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 font-medium">Harga Sewa per Hari (Rp)</label>
        <input type="number" name="harga_sewa"
            value="{{ old('harga_sewa', $peralatan->harga_sewa ?? '') }}"
            class="w-full border rounded-lg p-3" min="0" required>
        @error('harga_sewa')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 font-medium">Stok</label>
        <input type="number" name="stok"
            value="{{ old('stok', $peralatan->stok ?? '') }}"
            class="w-full border rounded-lg p-3" min="0" required>
        @error('stok')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-2 font-medium">Kondisi</label>
        <select name="kondisi" class="w-full border rounded-lg p-3" required>
            <option value="">Pilih Kondisi</option>
            @foreach (['Baik', 'Rusak', 'Perlu Perbaikan'] as $kondisi)
                <option value="{{ $kondisi }}"
                    {{ old('kondisi', $peralatan->kondisi ?? '') == $kondisi ? 'selected' : '' }}>
                    {{ $kondisi }}
                </option>
            @endforeach
        </select>
        @error('kondisi')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block mb-2 font-medium">Gambar Peralatan</label>

        <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full border rounded-lg p-3" onchance="previewGambar(event)">

        <div class="mt-4">
            <img id="preview" src="{{ isset($peralatan) && $peralatan->gambar ? asset('storage/' . $peralatan->gambar) : '' }}"
            class="{{ isset($peralatan) && $peralatan->gambar ? '' : 'hidden' }} w-40 h-40 object-cover rounded-lg border">
        </div>

        @error('gambar')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    <script>
        function previewGambar(event) {
            const gambar = event.target.files[0];
            const preview = document.getElementById('preview');

            if (gambar) {
                preview.src = URL.createObjectURL(gambar);
                preview.classList.remove('hidden');
            }
        }
    </script>

    <div class="md:col-span-2">
        <label class="block mb-2 font-medium">Keterangan</label>
        <textarea name="keterangan" rows="3"
            class="w-full border rounded-lg p-3">{{ old('keterangan', $peralatan->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

</div>