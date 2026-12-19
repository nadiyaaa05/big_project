
<x-layouts.customer>
    {{-- Navbar --}}
    <x-customer.navbar-landing />

    {{-- Hero Section --}}
    <x-customer.hero />

    {{-- Paket Penyewaan --}}
    <section id="paket" class="bg-[#1c1c1c] py-20">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-green-500 text-sm font-semibold tracking-wider uppercase">
                        Pilihan Kami
                    </span>

                    <h2 class="text-3xl font-bold text-white mt-2">
                        Paket Penyewaan
                    </h2>

                    <p class="text-gray-400 mt-3">
                        Pilih paket perlengkapan outdoor sesuai kebutuhan petualanganmu.
                    </p>
                </div>
            </div>

            @if ($pakets->count() > 0)

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach ($pakets as $paket)
                        <x-customer.package-card :paket="$paket" />
                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $pakets->links() }}
                </div>

            @else

                <div class="bg-[#242424] border border-white/10 rounded-xl p-12 text-center">
                    <div class="text-5xl mb-4">🏕️</div>

                    <h3 class="text-xl font-bold text-white">
                        Belum Ada Paket Penyewaan
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Paket penyewaan belum tersedia. Silakan kunjungi kembali nanti.
                    </p>
                </div>

            @endif

        </div>
    </section>

    {{-- Tentang CampRent --}}
    <section id="tentang" class="bg-[#171717] py-20">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <span class="text-green-500 text-sm font-semibold uppercase tracking-wider">
                Tentang Kami
            </span>

            <h2 class="text-3xl font-bold text-white mt-3">
                Petualangan Lebih Mudah Bersama CampRent
            </h2>

            <p class="text-gray-400 max-w-3xl mx-auto mt-5 leading-relaxed">
                CampRent merupakan sistem informasi penyewaan peralatan outdoor
                berbasis web yang membantu customer menemukan dan menyewa
                perlengkapan kegiatan outdoor melalui pilihan paket penyewaan.
                Dengan CampRent, proses penyewaan menjadi lebih praktis dan terorganisir.
            </p>

        </div>
    </section>

    {{-- Footer --}}
    <x-customer.footer />

</x-layouts.customer>