<x-layouts.customer title="Detail Paket - CampRent">

    {{-- Navbar Customer --}}
    <x-customer.navbar-landing />

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{-- Tombol Kembali --}}
        <a href="{{ route('paket.index') }}"
            class="inline-flex items-center gap-2 text-green-500 hover:text-green-400 text-sm font-medium transition">
            ← Kembali ke Paket Penyewaan
        </a>

        {{-- Detail Paket --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-8">

            {{-- Informasi Paket --}}
            <div class="bg-[#1b2027] border border-white/10 rounded-2xl p-7">

                <div class="inline-block bg-green-900/40 text-green-400 text-xs font-bold px-4 py-2 rounded-full mb-5">
                    PAKET PENYEWAAN
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-white mb-5">
                    {{ $paket->nama_paket }}
                </h1>

                <p class="text-gray-400 leading-relaxed">
                    {{ $paket->deskripsi ?? 'Paket perlengkapan camping yang disiapkan untuk mendukung petualangan outdoor Anda.' }}
                </p>

                {{-- Harga --}}
                <div class="mt-8 p-5 bg-[#171b20] border border-white/10 rounded-xl">
                    <p class="text-sm text-gray-400 mb-2">
                        Harga Paket
                    </p>

                    <h2 class="text-3xl font-bold text-green-500">
                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Durasi penyewaan: {{ $paket->lama_sewa }} hari
                    </p>
                </div>

                {{-- Tombol Sewa --}}
                <div class="mt-8">
                    @auth
                        <a href="{{ route('customer.paket.sewa', $paket->id) }}"
                            class="block text-center bg-green-700 hover:bg-green-600 text-white font-semibold py-3.5 rounded-xl transition">
                            Sewa Paket Sekarang →
                        </a>
                    @else
                        <a href="{{ route('login', ['redirect' => route('customer.paket.sewa', $paket->id)]) }}"
                            class="block text-center bg-green-700 hover:bg-green-600 text-white font-semibold py-3.5 rounded-xl transition">
                            Login untuk Menyewa →
                        </a>

                        <p class="text-center text-gray-500 text-xs mt-3">
                            Silakan login terlebih dahulu untuk melakukan penyewaan.
                        </p>
                    @endauth
                </div>

            </div>

            {{-- Daftar Peralatan --}}
            <div class="bg-[#1b2027] border border-white/10 rounded-2xl p-7">

                <h2 class="text-xl font-bold text-white mb-2">
                    Peralatan dalam Paket
                </h2>

                <p class="text-gray-400 text-sm mb-6">
                    Berikut perlengkapan yang termasuk dalam paket penyewaan ini.
                </p>


                @if ($peralatan->count() > 0)

                    <div class="space-y-4">

                        @foreach ($peralatan as $item)
                            <div class="flex items-center gap-4 bg-[#171b20] border border-white/10 rounded-xl p-4">

                                {{-- Gambar Peralatan --}}
                                <div class="w-20 h-20 bg-white rounded-lg overflow-hidden flex-shrink-0">

                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}"
                                            alt="{{ $item->nama_peralatan }}" class="w-full h-full object-contain p-2">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-2xl">
                                            🏕️
                                        </div>
                                    @endif

                                </div>

                                {{-- Informasi Peralatan --}}
                                <div class="flex-1 min-w-0">

                                    <h3 class="font-semibold text-white">
                                        {{ $item->nama_peralatan }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $item->kategori->name ?? 'Umum' }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Kondisi: {{ $item->kondisi }}
                                    </p>

                                </div>

                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="text-center py-12 bg-[#171b20] rounded-xl border border-white/10">
                        <p class="text-4xl mb-3">🏕️</p>

                        <p class="text-gray-400">
                            Belum ada peralatan dalam paket ini.
                        </p>
                    </div>

                @endif


            </div>

        </div>

        {{-- Footer --}}
        <footer class="border-t border-white/10 mt-16 pt-6 pb-6 text-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} CampRent. Temukan Petualanganmu.
            </p>
        </footer>

    </main>

</x-layouts.customer>
