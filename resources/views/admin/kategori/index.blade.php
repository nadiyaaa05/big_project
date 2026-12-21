
<x-layouts.admin title="Kategori Peralatan">

    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-white">
                    Kategori Peralatan
                </h2>

                <p class="text-gray-500 mt-1">
                    Kelola kategori peralatan outdoor.
                </p>
            </div>

            <a href="{{ route('admin.kategori.create') }}"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition duration-200">
                + Tambah Kategori
            </a>
        </div>
    </x-slot>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    {{-- Konten Utama --}}
    <div class="bg-[#242424] rounded-xl shadow-sm border border-white/10 p-6">

        {{-- Pencarian --}}
        <form action="{{ route('admin.kategori.index') }}" method="GET"
            class="flex flex-col sm:flex-row gap-3 mb-6">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kategori..."
                class="flex-1 bg-[#171717] border border-white/10 text-white rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-red-600 placeholder-gray-500">

            <button type="submit"
                class="bg-red-700 hover:bg-red-800 text-white px-5 py-2 rounded-lg transition">
                Cari
            </button>

            <a href="{{ route('admin.kategori.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg text-center transition">
                Reset
            </a>

        </form>

        {{-- Tabel Kategori --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left border-separate border-spacing-y-1">

                <thead class="bg-[#333333] text-gray-300">
                    <tr>
                        <th class="p-4 rounded-l-lg">No</th>
                        <th class="p-4">Nama Kategori</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr class="bg-[#2b2b2b] hover:bg-[#353535] transition">

                            <td class="p-4 text-gray-400">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4 font-medium text-white">
                                {{ $category->name }}
                            </td>

                            <td class="p-4 text-gray-400">
                                {{ $category->description ?? '-' }}
                            </td>

                            <td class="p-4">
                                <div class="flex justify-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.kategori.edit', $category->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm transition">
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    <form
                                        action="{{ route('admin.kategori.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-500">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $categories->links() }}
        </div>

    </div>

    {{-- Kembali ke Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
        class="inline-block mt-6 text-red-500 hover:text-red-400 hover:underline transition">
        ← Kembali ke Dashboard
    </a>

</x-layouts.admin>
