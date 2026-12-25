<x-layouts.customer title="Detail Paket - DJD Rental Outdoor">

    <x-customer.navbar-landing />

    <main class="mx-auto max-w-7xl px-6 py-10">

        {{-- Tombol Kembali --}}
        <a href="{{ route('customer.paket.index') }}"
            class="inline-flex items-center gap-2 text-emerald-500 hover:text-emerald-400 text-sm font-medium transition">
            ← Kembali ke Paket Penyewaan
        </a>

        {{-- Detail Paket --}}
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-10">

            {{-- Informasi Paket --}}
            <div class="rounded-2xl border border-white/10 bg-[#1b2027] p-6 md:p-7">

                <div class="mb-5 inline-block rounded-full bg-emerald-900/40 px-4 py-2 text-xs font-bold text-emerald-400">
                    PAKET PENYEWAAN
                </div>

                <h1 class="mb-5 text-3xl font-bold text-white md:text-4xl">
                    {{ $paket->nama_paket }}
                </h1>

                <p class="leading-relaxed text-gray-400">
                    {{ $paket->deskripsi ?? 'Paket perlengkapan camping yang disiapkan untuk mendukung petualangan outdoor Anda.' }}
                </p>

                {{-- Harga --}}
                <div class="mt-8 rounded-xl border border-white/10 bg-[#171b20] p-5">
                    <p class="mb-2 text-sm text-gray-400">
                        Harga Paket
                    </p>

                    <h2 class="text-3xl font-bold text-emerald-500">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Durasi penyewaan: {{ $paket->lama_sewa }} hari
                    </p>
                </div>

                {{-- Tombol Sewa --}}
                <div class="mt-8">
                    @auth
                        <a href="{{ route('customer.paket.sewa', $paket->id) }}"
                            class="block rounded-xl bg-emerald-700 py-3.5 text-center font-semibold text-white transition hover:bg-emerald-600">
                            Sewa Paket Sekarang →
                        </a>
                    @else
                        <a href="{{ route('login', ['redirect' => route('customer.paket.sewa', $paket->id)]) }}"
                            class="block rounded-xl bg-emerald-700 py-3.5 text-center font-semibold text-white transition hover:bg-emerald-600">
                            Login untuk Menyewa →
                        </a>

                        <p class="mt-3 text-center text-xs text-gray-500">
                            Silakan login terlebih dahulu untuk melakukan penyewaan.
                        </p>
                    @endauth
                </div>

            </div>

            {{-- Daftar Peralatan --}}
            <div class="rounded-2xl border border-white/10 bg-[#1b2027] p-6 md:p-7">

                <h2 class="mb-2 text-xl font-bold text-white">
                    Peralatan dalam Paket
                </h2>

                <p class="mb-6 text-sm text-gray-400">
                    Berikut perlengkapan yang termasuk dalam paket penyewaan ini.
                </p>

                @if ($peralatans->count() > 0)

                    <div class="space-y-4">

                        @foreach ($peralatans as $item)
                            <div class="flex items-center gap-4 rounded-xl border border-white/10 bg-[#171b20] p-4">

                                {{-- Gambar Peralatan --}}
                                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg bg-white">

                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}"
                                            alt="{{ $item->nama_peralatan }}"
                                            class="h-full w-full object-contain p-2">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-2xl">
                                            🏕️
                                        </div>
                                    @endif

                                </div>

                                {{-- Informasi Peralatan --}}
                                <div class="min-w-0 flex-1">

                                    <h3 class="font-semibold text-white">
                                        {{ $item->nama_peralatan }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $item->kategori->name ?? 'Umum' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Kondisi: {{ $item->kondisi }}
                                    </p>

                                </div>

                            </div>
                        @endforeach

                    </div>

                @else

                    <div class="rounded-xl border border-white/10 bg-[#171b20] py-12 text-center">
                        <p class="mb-3 text-4xl">🏕️</p>

                        <p class="text-gray-400">
                            Belum ada peralatan dalam paket ini.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </main>

</x-layouts.customer>