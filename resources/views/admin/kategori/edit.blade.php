<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Outdoor Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-stone-100 min-h-screen">

    <nav class="bg-green-800 text-white px-6 py-4">
        <h1 class="text-xl font-bold">Outdoor Rental</h1>
    </nav>

    <main class="max-w-3xl mx-auto p-6">

        <div class="mb-6">
            <h2 class="text-2xl font-bold">Edit Kategori</h2>
            <p class="text-stone-500 mt-1">
                Perbarui informasi kategori peralatan.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">

            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block font-medium mb-2">
                        Nama Kategori
                    </label>

                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-green-600">

                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="4"
                        class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-green-600">{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">

                    <a href="{{ route('admin.categories.index') }}"
                        class="bg-stone-200 hover:bg-stone-300 px-5 py-3 rounded-lg">
                        Batal
                    </a>

                    <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg">
                        Update Kategori
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>
