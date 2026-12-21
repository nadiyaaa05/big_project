
<x-layouts.admin title="Edit Kategori">

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Edit Kategori
            </h2>

            <p class="text-gray-500 mt-1">
                Perbarui informasi kategori peralatan.
            </p>
        </div>
    </x-slot>

    {{-- Form Edit Kategori --}}
    <div class="max-w-3xl mx-auto">

        <div class="bg-[#242424] rounded-xl border border-white/10 p-6 lg:p-8">

            <div class="mb-6 pb-5 border-b border-white/10">
                <h3 class="text-lg font-bold text-white">
                    Informasi Kategori
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Ubah informasi kategori sesuai kebutuhan.
                </p>
            </div>

            <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">

                @csrf
                @method('PUT')

                {{-- Nama Kategori --}}
                <div class="mb-5">

                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                        Nama Kategori
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $kategori->name) }}"
                        placeholder="Contoh: Peralatan Camping"
                        required
                        class="w-full bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 placeholder-gray-600 transition">

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Deskripsi --}}
                <div class="mb-7">

                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori..."
                        class="w-full bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 placeholder-gray-600 transition resize-none">{{ old('description', $kategori->description) }}</textarea>

                    @error('description')
                        <p class="text-red-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t border-white/10">

                    <a href="{{ route('admin.kategori.index') }}"
                        class="text-center bg-[#353535] hover:bg-[#454545] text-gray-300 px-5 py-3 rounded-lg text-sm font-semibold transition">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg text-sm font-semibold transition cursor-pointer">
                        Update Kategori
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
