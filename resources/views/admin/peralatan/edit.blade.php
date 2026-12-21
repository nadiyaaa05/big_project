
<x-layouts.admin title="Edit Peralatan">

    <x-slot name="header">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">
                Edit Data Peralatan
            </h2>
            <p class="text-gray-500 mt-1">
                Perbarui informasi peralatan yang tersedia.
            </p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-[#242424] border border-white/10 p-6 lg:p-8 rounded-xl shadow">

            <div class="mb-6 pb-5 border-b border-white/10">
                <h3 class="text-lg font-bold text-white">
                    Informasi Peralatan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Silakan ubah informasi peralatan sesuai kebutuhan.
                </p>
            </div>

            <form action="{{ route('admin.peralatan.update', $peralatan->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.peralatan._form')

                <div class="mt-8 pt-5 border-t border-white/10 flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a href="{{ route('admin.peralatan.index') }}"
                       class="px-5 py-3 rounded-lg border border-white/10 text-gray-300 hover:bg-white/5 transition text-center">
                        Kembali
                    </a>

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg font-semibold transition">
                        Update Data
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-layouts.admin>
