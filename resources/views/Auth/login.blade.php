<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DJD TrckRental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#111111] flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-[#242424] rounded-2xl shadow-lg p-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-white">
                DJD <span class="text-pink-500">TrckRental</span>
            </h1>

            <p class="text-sm font-semibold text-stone-500 mt-2">
                Silakan login untuk melanjutkan.
            </p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-pink-50 text-pink-700 p-3 rounded-lg mb-5 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-5 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-white mb-2">
                    Email
                </label>

                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required
                    autofocus
                    class="w-full border border-stone-300 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-pink-600 focus:border-pink-600">
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-white mb-2">
                    Password
                </label>

                <input type="password" name="password" placeholder="Masukkan password" required
                    class="w-full border border-stone-300 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-pink-600 focus:border-pink-600">
            </div>

            <!-- Role -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-white mb-2">
                    Login Sebagai
                </label>

                <select name="role" required
                    class="w-full border border-stone-300 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-pink-600 focus:border-pink-600">
                    <option class="text-black" value="">Pilih Role</option>

                    <option class="text-black" value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option class="text-black" value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>
                </select>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember" value="1"
                        class="rounded border-stone-300 text-pink-700 focus:ring-pink-600">
                    Ingat saya
                </label>
            </div>

            <!-- Forgot Password -->
            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}"
                    class="text-pink-700 hover:text-pink-800 hover:underline text-sm font-medium">
                    Lupa Password?
                </a>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-pink-700 hover:bg-pink-800 text-white font-semibold py-3 rounded-lg transition duration-200">
                Login
            </button>

        </form>

        <!-- Register Link -->
        <p class="text-center text-sm text-stone-500 mt-6">
            Belum punya akun?

            <a href="{{ route('register') }}" class="text-pink-700 font-semibold hover:underline">
                Daftar sekarang
            </a>
        </p>

    </div>

</body>

</html>
