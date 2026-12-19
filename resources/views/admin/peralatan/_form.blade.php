
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Kode Peralatan --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Kode Peralatan <span class="text-red-500">*</span>
        </label>

        <input
            type="text"
            name="kode_peralatan"
            value="{{ old('kode_peralatan', $peralatan->kode_peralatan ?? '') }}"
            placeholder="Contoh: PRL001"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-600">

        @error('kode_peralatan')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama Peralatan --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Nama Peralatan <span class="text-red-500">*</span>
        </label>

        <input
            type="text"
            name="nama_peralatan"
            value="{{ old('nama_peralatan', $peralatan->nama_peralatan ?? '') }}"
            placeholder="Contoh: Tenda Camping"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-600">

        @error('nama_peralatan')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kategori --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Kategori <span class="text-red-500">*</span>
        </label>

        <select
            name="kategori_id"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600">

            <option value="" class="bg-[#242424]">Pilih Kategori</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('kategori_id', $peralatan->kategori_id ?? '') == $category->id ? 'selected' : '' }}
                    class="bg-[#242424]">

                    {{ $category->name }}

                </option>
            @endforeach

        </select>

        @error('kategori_id')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Harga Sewa --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Harga Sewa per Hari (Rp) <span class="text-red-500">*</span>
        </label>

        <input
            type="number"
            name="harga_sewa"
            value="{{ old('harga_sewa', $peralatan->harga_sewa ?? '') }}"
            placeholder="Contoh: 50000"
            min="0"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-600">

        @error('harga_sewa')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Stok --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Stok <span class="text-red-500">*</span>
        </label>

        <input
            type="number"
            name="stok"
            value="{{ old('stok', $peralatan->stok ?? '') }}"
            placeholder="Masukkan jumlah stok"
            min="0"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-600">

        @error('stok')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kondisi --}}
    <div>
        <label class="block mb-2 text-sm font-medium text-gray-300">
            Kondisi <span class="text-red-500">*</span>
        </label>

        <select
            name="kondisi"
            required
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600">

            <option value="" class="bg-[#242424]">Pilih Kondisi</option>

            @foreach (['Baik', 'Rusak', 'Perlu Perbaikan'] as $kondisi)
                <option
                    value="{{ $kondisi }}"
                    {{ old('kondisi', $peralatan->kondisi ?? '') == $kondisi ? 'selected' : '' }}
                    class="bg-[#242424]">

                    {{ $kondisi }}

                </option>
            @endforeach

        </select>

        @error('kondisi')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Gambar --}}
    <div class="md:col-span-2">

        <label class="block mb-2 text-sm font-medium text-gray-300">
            Gambar Peralatan
        </label>

        <input
            type="file"
            name="gambar"
            id="gambar"
            accept="image/*"
            onchange="previewGambar(event)"
            class="w-full bg-[#171717] border border-white/10 text-gray-400 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 file:bg-red-600 file:text-white file:border-0 file:rounded-md file:px-4 file:py-2 file:mr-3 file:cursor-pointer">

        @error('gambar')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror

        {{-- Preview Gambar --}}
        <div class="mt-4">

            <img
                id="preview"
                src="{{ isset($peralatan) && $peralatan->gambar ? asset('storage/' . $peralatan->gambar) : '' }}"
                class="{{ isset($peralatan) && $peralatan->gambar ? '' : 'hidden' }} w-48 h-48 object-cover rounded-lg border border-white/10">

        </div>

    </div>

    {{-- Keterangan --}}
    <div class="md:col-span-2">

        <label class="block mb-2 text-sm font-medium text-gray-300">
            Keterangan
        </label>

        <textarea
            name="keterangan"
            rows="4"
            placeholder="Masukkan keterangan tambahan mengenai peralatan..."
            class="w-full bg-[#171717] border border-white/10 text-white rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-600 resize-none">{{ old('keterangan', $peralatan->keterangan ?? '') }}</textarea>

        @error('keterangan')
            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
        @enderror

    </div>

</div>

{{-- Preview Gambar --}}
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
