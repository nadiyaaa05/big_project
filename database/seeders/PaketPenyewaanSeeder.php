<?php

namespace Database\Seeders;

use App\Models\PaketPenyewaan;
use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PaketPenyewaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pakets = [
            [
                'nama_paket' => 'Paket Camping 2 Orang',
                'peralatan' => ['PRL001', 'PRL008', 'PRL009'],
                'harga' => 60000,
                'lama_sewa' => '1 Hari',
                'keterangan' => 'Paket camping untuk dua orang.',
            ],

            [
                'nama_paket' => 'Paket Camping 4 Orang',
                'peralatan' => ['PRL002', 'PRL008', 'PRL009'],
                'harga' => 10000,
                'lama_sewa' => '1 Hari',
                'keterangan' => 'Paket camping untuk empat orang.',
            ],

            [
                'nama_paket' => 'Paket Hiking',
                'peralatan' => ['PRL004', 'PRL014', 'PRL019'],
                'harga' => 50000,
                'lama_sewa' => '1 Hari',
                'keterangan' => 'Paket perlengkapan untuk kegiatan hiking.',
            ],
        ];

        foreach ($pakets as $paket) {

            $peralatanIds = Peralatan::whereIn(
                'kode_peralatan',
                $paket['peralatan']
            )->pluck('id')->toArray();

            PaketPenyewaan::updateOrCreate(
                ['nama_paket' => $paket['nama_paket']],
                [
                    'peralatan_id' => $peralatanIds,
                    'harga' => $paket['harga'],
                    'lama_sewa' => $paket['lama_sewa'],
                    'keterangan' => $paket['keterangan'],
                ]
            );
        }
    }
}
