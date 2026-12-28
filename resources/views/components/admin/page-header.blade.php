@props(['title', 'breadcrumb', 'user' => null])

<div class="mb-9">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
        <span>Dashboard</span>
        <span>/</span>
        <span class="text-pink-500">{{ $breadcrumb }}</span>
    </div>

    {{-- Judul Halaman --}}
    <h2 class="text-3xl font-bold text-white tracking-tight">
        {{ $title }}
    </h2>

    {{-- Deskripsi --}}
    <p class="text-gray-400 mt-2">
        Admin is back! 🔥 Cek rentalan, atur peralatan,
        dan pastikan semuanya aman terkendali.
    </p>

    {{-- Garis Aksen --}}
    <div class="w-16 h-1 bg-pink-500 rounded-full mt-5"></div>

</div>
