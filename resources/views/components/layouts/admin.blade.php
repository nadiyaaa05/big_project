<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin - DJD TrckRental' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111111] min-h-screen text-gray-100 relative">

    {{-- Background Gradient Hijau --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden">

        <div
            class="absolute -top-20 -right-20
            w-[500px] h-[500px]
            bg-pink-600/10 blur-[150px] rounded-full">
        </div>

        <div
            class="absolute bottom-0 -left-20
            w-[400px] h-[400px]
            bg-pink-700/10 blur-[150px] rounded-full">
        </div>

    </div>

    {{-- Navbar --}}
    <div class="relative z-50">
        <x-admin.navbar :user="auth()->user()" />
    </div>

    {{-- Main Content --}}
    <main class="relative z-10 max-w-7xl mx-auto p-6 lg:p-8">

        {{-- Page Header --}}
        @isset($header)
            {{ $header }}
        @endisset

        {{-- Main Content --}}
        {{ $slot }}

        {{-- Footer --}}
        <footer
            class="mt-12 pt-6 border-t border-white/10
            flex flex-col sm:flex-row justify-center gap-2
            text-xs text-white-500">

            <p>
                © {{ date('Y') }}
                <span class="text-white-500 font-semibold">
                    DJD <span class="text-pink-500">TrckRental.</span>
                </span>
            </p>

        </footer>

    </main>

</body>

</html>
