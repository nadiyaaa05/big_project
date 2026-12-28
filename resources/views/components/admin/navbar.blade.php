<nav
    class="bg-[#080808]/95 backdrop-blur-md border-b border-white/10
    px-6 py-4 flex justify-between items-center
    sticky top-0 z-50">

    {{-- Logo dan Branding DJD --}}
    <div class="flex items-center gap-3">

        {{-- Logo --}}
        <div
            class="bg-pink-600 w-11 h-11 rounded-xl
            flex items-center justify-center shadow-lg shadow-pink-900/20 transition duration-200">

            <span class="text-sm font-extrabold text-white tracking-wider">
                DJD
            </span>

        </div>

        {{-- Nama Brand --}}
        <div>
            <h1 class="text-xl font-bold tracking-wide text-white">
                DJD
            </h1>

            <p class="text-xs font-semibold tracking-wider text-pink-500">
                TRCKRENTAL
            </p>
        </div>

    </div>

    {{-- Informasi Admin --}}
    <div class="flex items-center gap-4">

        <div class="hidden sm:block text-right">

            <p class="text-sm font-semibold text-gray-200">
                {{ $user->name }}
            </p>

            <p class="text-xs font-semibold text-pink-500">
                Admin DJDtrck
            </p>

        </div>

        {{-- Avatar Admin --}}
        <div
            class="w-10 h-10 rounded-full
            bg-pink-500/15 border border-pink-500/30
            flex items-center justify-center">

            <span class="text-pink-400 font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>

        </div>

        {{-- Tombol Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="bg-pink-600 hover:bg-pink-500
                text-white px-5 py-2.5 rounded-lg
                text-sm font-semibold
                shadow-lg shadow-pink-900/20
                transition duration-200">

                Logout

            </button>
        </form>

    </div>

</nav>
