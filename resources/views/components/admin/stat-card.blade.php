@props(['title', 'value' => '-', 'icon', 'description'])

<div class="mb-10">

    <div class="flex items-center justify-between mb-5">
        <h3 class="text-lg font-bold text-white">
            Ringkasan Sistem
        </h3>

        <span class="text-xs text-gray-500">
            OVERVIEW
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Total Kategori -->
        <div
            class="bg-[#242424] border border-white/10 rounded-xl p-5 hover:border-red-500/50 transition duration-300 group">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-400">
                        {{ $title }}
                    </p>

                    <h3 class="text-3xl font-bold text-white mt-3">
                        {{ $value }}
                    </h3>
                </div>

                <div
                    class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-xl group-hover:bg-red-500/20 transition">
                    {{ $icon }}
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-white/10">
                <p class="text-xs text-gray-500">
                    {{ $description }}
                </p>
            </div>

        </div>


        <!-- Total Peralatan -->
        {{-- <div
            class="bg-[#242424] border border-white/10 rounded-xl p-5 hover:border-red-500/50 transition duration-300 group">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-400">
                        {{ $title }}
                    </p>

                    <h3 class="text-3xl font-bold text-white mt-3">
                        {{ $value }}
                    </h3>
                </div>

                <div
                    class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-xl group-hover:bg-red-500/20 transition">
                    {{ $icon }}
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-white/10">
                <p class="text-xs text-gray-500">
                    {{ $description }}
                </p>
            </div>

        </div> --}}


        <!-- Total Paket -->
        {{-- <div
            class="bg-[#242424] border border-white/10 rounded-xl p-5 hover:border-red-500/50 transition duration-300 group">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-400">
                        {{ $title }}
                    </p>

                    <h3 class="text-3xl font-bold text-white mt-3">
                        {{ $value }}
                    </h3>
                </div>

                <div
                    class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-xl group-hover:bg-red-500/20 transition">
                    {{ $icon }}
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-white/10">
                <p class="text-xs text-gray-500">
                    {{ $description }}
                </p>
            </div>

        </div> --}}


        <!-- Total Transaksi -->
        {{-- <div
            class="bg-[#242424] border border-white/10 rounded-xl p-5 hover:border-red-500/50 transition duration-300 group">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-400">
                        {{ $title }}
                    </p>

                    <h3 class="text-3xl font-bold text-white mt-3">
                        {{ $value }}
                    </h3>
                </div>

                <div
                    class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-xl group-hover:bg-red-500/20 transition">
                    {{ $icon }}
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-white/10">
                <p class="text-xs text-gray-500">
                    {{ $description }}
                </p>
            </div>

        </div> --}}

    </div>
</div>
