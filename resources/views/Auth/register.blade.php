
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Outdoor Rental</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 flex items-center justify-center p-4">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-stone-800">
                Outdoor Rental
            </h1>
            <p class="text-sm text-stone-500 mt-2">
                Buat akun untuk mulai menyewa peralatan outdoor.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-5 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Email
                    </label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Nomor Telepon
                    </label>
                    <input type="text" name="phone"
                        value="{{ old('phone') }}"
                        required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Alamat
                    </label>
                    <textarea name="address" rows="2" required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Password
                    </label>
                    <input type="password" name="password"
                        required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation"
                        required
                        class="w-full border border-stone-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-green-600 outline-none">
                </div>

                <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-lg transition">
                    Daftar Sekarang
                </button>

            </div>
        </form>

        <p class="text-center text-sm text-stone-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('auth.register') }}"
                class="text-green-700 font-semibold hover:underline">
                Login
            </a>
        </p>

    </div>

</body>
</html>
