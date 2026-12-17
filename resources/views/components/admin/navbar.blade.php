<nav class="bg-[#111111] border-b border-white/10 px-6 py-4 flex justify-between items-center sticky top-0 z-50">

    <div class="flex items-center gap-3">
        <div class="bg-red-600 w-10 h-10 rounded-xl flex items-center justify-center">
            <span class="text-sm font-extrabold text-white tracking-wider">DJD</span>
        </div>

        <div>
            <h1 class="text-xl font-bold tracking-wide">
                <span class="text-red-500">TrackRental</span>
            </h1>
        </div>
    </div>

    <div class="flex items-center gap-4">

        <div class="hidden sm:block text-right">
            <p class="text-sm font-semibold text-gray-200">
                {{ $user->name }}
            </p>
            <p class="text-xs text-red-500">
                Admin DJDtrck
            </p>
        </div>

        <div class="w-10 h-10 rounded-full bg-red-600/20 border border-red-500/30 flex items-center justify-center">
            <span class="text-red-400 font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition duration-200">
                Logout
            </button>
        </form>

    </div>
</nav>
