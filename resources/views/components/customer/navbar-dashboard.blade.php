<nav class="bg-[#080808] border-b border-[#292929]
    text-white px-6 py-4 flex justify-between items-center">

    {{-- Logo --}}
    <a href="{{ route('customer.dashboard') }}" class="text-xl font-bold">
        DJD<span class="text-green-500">Rental Outdoor</span>
    </a>

    <div class="flex items-center gap-4">

        {{-- Profil Customer --}}
        <a href="{{ route('customer.profile.edit') }}"
            class="group flex flex-col items-center justify-center
            text-gray-300 hover:text-green-500 transition">

            <div class="w-10 h-10 rounded-full bg-[#292929]
                border border-[#444444] flex items-center justify-center
                group-hover:bg-green-600 group-hover:border-green-500 transition">

                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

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
                class="bg-red-600 hover:bg-red-700 px-5 py-2
                rounded-lg text-sm font-semibold transition">
                Logout
            </button>
        </form>

    </div>
</nav>