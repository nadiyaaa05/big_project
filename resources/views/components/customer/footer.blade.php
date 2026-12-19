
<footer class="bg-[#111111] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col md:flex-row justify-between gap-6">

            <div>
                <h2 class="text-xl font-bold text-white">
                    🏕️ CampRent
                </h2>

                <p class="text-sm text-gray-500 mt-3 max-w-md">
                    Solusi penyewaan peralatan outdoor yang praktis,
                    mudah, dan terjangkau untuk setiap petualangan.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-3">Navigasi</h3>

                <div class="space-y-2 text-sm text-gray-500">
                    <a href="{{ route('landing') }}" class="block hover:text-green-400">
                        Beranda
                    </a>
                    <a href="#paket" class="block hover:text-green-400">
                        Paket Penyewaan
                    </a>
                    <a href="{{ url('/riwayat-transaksi') }}" class="block hover:text-green-400">
                        Riwayat Transaksi
                    </a>
                </div>
            </div>

        </div>

        <div class="border-t border-white/10 mt-8 pt-6 text-center">
            <p class="text-xs text-gray-600">
                © {{ date('Y') }} CampRent. Outdoor Rental Management System.
            </p>
        </div>

    </div>
</footer>
