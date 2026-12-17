<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - DJDtrck Rental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111111] min-h-screen text-white flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-[#222222] border border-[#393939] rounded-2xl p-8">

        <!-- Header -->
        <div class="text-center mb-8">

            <div class="w-20 h-20 rounded-full bg-red-600 flex items-center justify-center mx-auto mb-5">

                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">

                    <rect x="3" y="11" width="18" height="11" rx="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />

                </svg>

            </div>

            <h1 class="text-2xl font-bold">
                Lupa Password?
            </h1>

            <p class="text-sm text-gray-400 mt-2">
                Masukkan email dan buat password baru untuk akun kamu.
            </p>

        </div>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="bg-red-900/40 border border-red-600 text-red-400 p-3 rounded-lg mb-5 text-sm">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('password.update') }}" method="POST">

            @csrf

            <!-- Email -->
            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Email Terdaftar
                </label>

                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email akun kamu"
                    required
                    class="w-full bg-[#151515] border border-[#444444]
                    rounded-lg px-4 py-3 text-white
                    focus:outline-none focus:border-red-500">

                @error('email')
                    <p>{{ $message }}</p>
                @enderror

            </div>

            <!-- Password Baru -->
            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Password Baru
                </label>

                <input type="password" name="password" placeholder="Masukkan password baru" required
                    class="w-full bg-[#151515] border border-[#444444]
                    rounded-lg px-4 py-3 text-white
                    focus:outline-none focus:border-red-500">

                <p class="text-xs text-gray-500 mt-2">
                    Minimal 8 karakter.
                </p>

                @error('password')
                    <p>{{ $message }}</p>
                @enderror

            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-6">

                <label class="block text-sm font-medium mb-2">
                    Konfirmasi Password Baru
                </label>

                <input type="password" name="password_confirmation" placeholder="Masukkan ulang password baru" required
                    class="w-full bg-[#151515] border border-[#444444]
                    rounded-lg px-4 py-3 text-white
                    focus:outline-none focus:border-red-500">

            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white
                font-semibold py-3 rounded-lg transition duration-300">

                Simpan Password Baru

            </button>

        </form>

        <!-- Back to Login -->
        <p class="text-center text-sm text-gray-400 mt-6">

            <a href="{{ route('login') }}" class="text-red-500 font-semibold hover:underline">

                Kembali ke Login

            </a>

        </p>

    </div>

</body>

</html>
