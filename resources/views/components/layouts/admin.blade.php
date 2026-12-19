
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin - Outdoor Rental' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#171717] min-h-screen text-gray-100">

    {{-- Navbar --}}
    <x-admin.navbar :user="auth()->user()" />

    <main class="max-w-7xl mx-auto p-6 lg:p-8">

        {{-- Page Header --}}
        @isset($header)
            {{ $header }}
        @endisset

        {{-- Main Content --}}
        {{ $slot }}

        {{-- Footer --}}
        <footer class="mt-12 pt-6 border-t border-white/10
            flex flex-col sm:flex-row justify-center gap-2
            text-xs text-gray-600">

            <p>
                © {{ date('Y') }} Outdoor Rental Management System.
            </p>

        </footer>

    </main>

</body>
</html>
