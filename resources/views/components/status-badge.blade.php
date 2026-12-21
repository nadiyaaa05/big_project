@props(['status'])

@php
    $statusClass = match (strtolower($status)) {
        'menunggu' => 'bg-yellow-500/10 text-yellow-400 ring-yellow-500/20',
        'berhasil' => 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20',
        'ditolak' => 'bg-red-500/10 text-red-400 ring-red-500/20',
        'selesai' => 'bg-blue-500/10 text-blue-400 ring-blue-500/20',
        default => 'bg-gray-500/10 text-gray-400 ring-gray-500/20',
    };
@endphp

<span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 {{ $statusClass }}">
    {{ $status }}
</span>