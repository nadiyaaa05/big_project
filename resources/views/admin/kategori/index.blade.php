<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Peralatan - Outdoor Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

    {{-- <nav class="bg-green-800 text-white px-6 py-4 flex justify-between">
        <h1 class="text-xl font-bold">Outdoor Rental</h1>

        <div class="flex items-center gap-4">
            <span>{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 px-4 py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </nav> --}}

    <x-admin.navbar :user="$user"></x-admin.navbar>

    <main class="max-w-7xl mx-auto p-6 lg:p-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-stone-800 text-white">
                    Kategori Peralatan
                </h2>
                <p class="text-stone-500 mt-1">
                    Kelola kategori peralatan outdoor.
                </p>
            </div>

            <a href="{{ route('kategori.create') }}"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition duration-200">
                + Tambah Kategori
            </a>
        </div>

        <!-- Pesan sukses -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan error -->
        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-gray rounded-xl shadow-sm border p-6">

            <!-- Pencarian -->
            <form action="#" method="GET" class="flex gap-3 mb-6">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="flex-1 border rounded-lg px-4 py-2 outline-none focus:ring-2 focus:ring-green-600">

                <button type="submit" class="bg-red-700 text-white px-5 py-2 rounded-lg">
                    Cari
                </button>

                <a href="#" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Reset
                </a>
            </form>

            <!-- Tabel -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-1">

                    <thead class="bg-gray-500">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Nama Kategori</th>
                            <th class="p-4">Deskripsi</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr class="border-b hover:bg-gray-700">

                                <td class="p-4">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td class="p-4 font-medium">
                                    {{ $category->name }}
                                </td>

                                <td class="p-4 text-stone-600">
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('kategori.edit', $category->id) }}"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('kategori.destroy', $category->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-stone-500">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $categories->links() }}
            </div>

        </div>

        <a href="{{ route('dashboard') }}" class="inline-block mt-6 text-red-500 hover:underline">
            ← Kembali ke Dashboard
        </a>

    </main>

</body>

</html>
