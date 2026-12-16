<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Outdoor Rental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-stone-800">
                Outdoor Rental
            </h1>

            <p class="text-sm text-stone-500 mt-2">
                Silakan login untuk melanjutkan.
            </p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-5 text-sm">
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
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Email
                </label>

                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required
                    autofocus
                    class="w-full border border-stone-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Password
                </label>

                <input type="password" name="password" placeholder="Masukkan password" required
                    class="w-full border border-stone-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
            </div>

            <!-- Role -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-stone-700 mb-2">
                    Login Sebagai
                </label>

                <select name="role" required
                    class="w-full border border-stone-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600">
                    <option value="">Pilih Role</option>

                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>
                </select>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="remember" value="1"
                        class="rounded border-stone-300 text-green-700 focus:ring-green-600">
                    Ingat saya
                </label>
            </div>

            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="text-success text-decoration-none small">
                    Lupa Password?
                </a>
            </div>

            {{-- <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="text-success text-decoration-none small">
                    Lupa Password?
                </a>
            </div> --}}

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 rounded-lg transition duration-200">
                Login
            </button>

        </form>

        <!-- Register Link -->
        <p class="text-center text-sm text-stone-500 mt-6">
            Belum punya akun?

            <a href="{{ route('register.index') }}" class="text-green-700 font-semibold hover:underline">
                Daftar sekarang
            </a>
        </p>

    </div>

</body>

</html>
