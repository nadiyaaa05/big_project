<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peralatan - CampRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

        <h1 class="text-2xl font-bold  mb-6">
            Edit Data Peralatan
        </h1>

        <form action="{{ route('peralatan.update', $peralatan->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('peralatan._form')

            <div class="mt-6 flex gap-3">
                <button type="submit" class="bg-green-800 text-white px-5 py-3 rounded-lg">
                    Update Data
                </button>

                <a href="{{ route('peralatan.index') }}" class="bg-gray-500 text-white px-5 py-3 rounded-lg">
                    Kembali
                </a>
            </div>

        </form>
        
    </div>
    
</body>
</html>