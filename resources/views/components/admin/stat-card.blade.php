@props(['title', 'value' => '-', 'icon', 'description'])

<div
    class="bg-[#1c1c1c] border border-white/10
    rounded-xl p-5
    hover:border-pink-500/50
    transition duration-300 group">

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
            class="w-11 h-11 rounded-xl
            bg-pink-500/10
            flex items-center justify-center text-xl
            group-hover:bg-pink-500/20 transition">

            {{ $icon }}

        </div>

    </div>

    <div class="mt-5 pt-4 border-t border-white/10">
        <p class="text-xs text-gray-500">
            {{ $description }}
        </p>
    </div>

</div>
