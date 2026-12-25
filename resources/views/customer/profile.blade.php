<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya - DJD Rental Outdoor</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111111] min-h-screen text-white">

    <!-- Navbar -->
    <nav class="bg-[#080808] border-b border-[#292929]
        px-6 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold">
            DJD <span class="text-red-500">Rental Outdoor</span>
        </h1>

        <a href="{{ route('customer.dashboard') }}" class="text-sm text-gray-300 hover:text-red-500 transition">
            ← Kembali ke Dashboard
        </a>

    </nav>


    <main class="max-w-3xl mx-auto p-6">

        <div class="bg-[#222222] border border-[#393939]
            rounded-2xl p-8">

            <!-- Foto Profil -->
            <div class="flex flex-col items-center mb-8">

                <div
                    class="w-24 h-24 rounded-full bg-red-600
                    flex items-center justify-center mb-4">

                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                        fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />

                    </svg>

                </div>

                <h2 class="text-2xl font-bold">
                    Profil Saya
                </h2>

                <p class="text-gray-400 text-sm mt-2">
                    Kelola informasi akun kamu
                </p>

            </div>


            <!-- Pesan Berhasil -->
            @if (session('success'))
                <div
                    class="bg-green-900/40 border border-green-600
                    text-green-400 p-4 rounded-lg mb-5">

                    {{ session('success') }}

                </div>
            @endif


            <!-- Form Profil -->
            <form action="{{ route('customer.profile.update') }}" method="POST">

                @csrf
                @method('PUT')


                <!-- Nama -->
                <div class="mb-5">

                    <label class="block text-sm font-medium mb-2">
                        Nama Lengkap
                    </label>

                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full bg-[#151515] border border-[#444444]
                        rounded-lg px-4 py-3 text-white
                        focus:outline-none focus:border-red-500">

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- Email -->
                <div class="mb-5">

                    <label class="block text-sm font-medium mb-2">
                        Email
                    </label>

                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full bg-[#151515] border border-[#444444]
                        rounded-lg px-4 py-3 text-white
                        focus:outline-none focus:border-red-500">

                    @error('email')
                        <p class="text-red-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- Password Baru -->
                <div class="mb-5">

                    <label class="block text-sm font-medium mb-2">
                        Password Baru
                    </label>

                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password"
                        autocomplete="new-password"
                        class="w-full bg-[#151515] border border-[#444444]
                        rounded-lg px-4 py-3 text-white
                        focus:outline-none focus:border-red-500">

                    <p class="text-xs text-gray-500 mt-2">
                        Minimal 8 karakter.
                    </p>

                    @error('password')
                        <p class="text-red-400 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- Konfirmasi Password -->
                <div class="mb-7">

                    <label class="block text-sm font-medium mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password" name="password_confirmation" placeholder="Masukkan ulang password baru"
                        autocomplete="new-password"
                        class="w-full bg-[#151515] border border-[#444444]
                        rounded-lg px-4 py-3 text-white
                        focus:outline-none focus:border-red-500">

                </div>


                <!-- Tombol -->
                <div class="flex flex-wrap justify-self-center gap-3">

                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 px-6 py-3
                        rounded-lg font-semibold transition duration-300">

                        Simpan Perubahan

                    </button>

                    <a href="{{ route('customer.dashboard') }}"
                        class="bg-[#393939] hover:bg-[#4a4a4a]
                        px-6 py-3 rounded-lg font-semibold
                        transition duration-300">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </main>

</body>

</html>
