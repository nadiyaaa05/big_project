
<x-layouts.admin title="Tambah Peralatan">

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Tambah Data Peralatan
            </h2>

            <p class="text-gray-500 mt-1">
                Tambahkan inventaris peralatan camping baru.
            </p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">

        <div class="bg-[#242424] border border-white/10 p-6 lg:p-8 rounded-xl shadow">

            {{-- Informasi Form --}}
            <div class="mb-6 pb-5 border-b border-white/10">
                <h3 class="text-lg font-bold text-white">
                    Informasi Peralatan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Lengkapi informasi peralatan yang akan ditambahkan.
                </p>
            </div>

            <form action="{{ route('admin.peralatan.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @include('admin.peralatan._form')

                {{-- Tombol Aksi --}}
                <div class="mt-8 pt-5 border-t border-white/10 flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a href="{{ route('admin.peralatan.index') }}"
                        class="text-center bg-[#353535] hover:bg-[#454545] text-gray-300 px-5 py-3 rounded-lg text-sm font-semibold transition">
                        Kembali
                    </a>

                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg text-sm font-semibold transition">
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
