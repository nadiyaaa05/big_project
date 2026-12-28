<x-layouts.admin title="Tambah Kategori">

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-self-start sm:items-center gap-4 mb-6">

            <div>
                <h2 class="text-2xl font-bold text-white">
                    Tambah Kategori
                </h2>

                <p class="text-gray-500 mt-1">
                    Tambahkan kategori baru untuk mengelompokkan peralatan camping.
                </p>
            </div>
        </div>
    </x-slot>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-5">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="max-w-3xl mx-auto bg-[#242424] border border-white/10 rounded-xl p-5 lg:p-8">

        <form action="{{ route('admin.kategori.store') }}" method="POST">

            @csrf

            {{-- Nama Kategori --}}
            <div class="mb-6">

                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                    Nama Kategori
                </label>

                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    placeholder="Contoh: Tenda, Tas Carrier, Peralatan Masak" required
                    class="w-full bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-500">

                @error('name')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- Deskripsi --}}
            <div class="mb-8">

                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                    Deskripsi
                </label>

                <textarea name="description" id="description" rows="4" placeholder="Masukkan deskripsi kategori..."
                    class="w-full bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-500 resize-none">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end gap-3 pt-5 border-t border-white/10">

                <a href="{{ route('admin.kategori.index') }}"
                    class="bg-[#353535] hover:bg-[#454545] text-gray-300 px-5 py-3 rounded-lg text-sm font-semibold transition">
                    Batal
                </a>

                <button type="submit"
                    class="bg-pink-600 hover:bg-pink-800 text-white px-5 py-3 rounded-lg text-sm font-semibold transition">
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin>
