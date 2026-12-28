@if (session('success'))
    <div class="mb-5 rounded-xl border border-pink-500/20 bg-pink-500/10 px-5 py-4 text-sm text-pink-400">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm text-red-400">
        {{ $errors->first() }}
    </div>
@endif
