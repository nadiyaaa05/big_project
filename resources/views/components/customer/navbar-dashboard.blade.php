<nav class="bg-[#080808] border-b border-[#292929]
    text-white px-6 py-4 flex justify-between items-center">

    {{-- Logo dan Branding DJD --}}
    <div class="flex items-center gap-3">

        {{-- Logo --}}
        <div
            class="bg-pink-700 w-11 h-11 rounded-xl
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

            <p class="text-xs font-semibold tracking-wider text-pink-700">
                TRCKRENTAL
            </p>
        </div>

    </div>

    <div class="flex items-center gap-4">

        {{-- Profil Customer --}}
        <a href="{{ route('customer.profile.edit') }}"
            class="group flex flex-col items-center justify-center
            text-gray-300 hover:text-pink-500 transition">

            <div
                class="w-10 h-10 rounded-full bg-pink-500
                border border-pink-700 flex items-center justify-center
                group-hover:bg-pink-400 group-hover:border-pink-600 transition">

                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />

                </svg>
            </div>

            <span class="text-xs mt-1 font-medium">
                {{ auth()->user()->name }}
            </span>
        </a>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="bg-pink-600 hover:bg-pink-900 px-5 py-2
                rounded-lg text-sm font-semibold transition">
                Logout
            </button>
        </form>

    </div>
</nav>
