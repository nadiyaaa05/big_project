<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

        <h1 class="text-2xl font-bold mb-6">
            Tambah Data Peralatan
        </h1>

        <form action="{{ route('peralatan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('peralatan._form')

            <div class="mt-6 flex gap-3">
                <button type="submit"
                    class="bg-green-800 text-white px-5 py-3 rounded-lg">
                    Simpan Data
                </button>

                <a href="{{ route('peralatan.index') }}"
                    class="bg-gray-500 text-white px-5 py-3 rounded-lg">
                    Kembali
                </a>
            </div>
        </form>

    </div>

</body>
</html>