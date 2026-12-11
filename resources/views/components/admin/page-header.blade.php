<div class="mb-9">

    <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
        <span>Dashboard</span>
        <span>/</span>
        <span class="text-red-500">{{ $breadcrumb }}</span>
    </div>

    <h2 class="text-3xl font-bold text-white tracking-tight">
        {{ $title }}
    </h2>

    <p class="text-gray-400 mt-2">
        Selamat datang kembali,
        <span class="text-red-400 font-semibold">{{ $user->name }}</span>.
        Kelola sistem rental peralatan outdoor di sini.
    </p>

    <div class="w-16 h-1 bg-red-600 rounded-full mt-5"></div>

</div>
