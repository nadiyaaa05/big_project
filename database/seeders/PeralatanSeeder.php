<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PeralatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            ['PRL001', 'Tenda Kapasitas 2 Orang', 'Tenda', 35000, 10],
            ['PRL002', 'Tenda Kapasitas 4 Orang', 'Tenda', 50000, 8],
            ['PRL003', 'Tenda Kapasitas 6 Orang', 'Tenda', 75000, 5],

            ['PRL004', 'Carrier 40 Liter', 'Tas dan Carrier', 25000, 10],
            ['PRL005', 'Carrier 60 Liter', 'Tas dan Carrier', 35000, 8],
            ['PRL006', 'Daypack 20 Liter', 'Tas dan Carrier', 15000, 7],
            ['PRL007', 'Hidropack 20 Liter', 'Tas dan Carrier', 10000, 9],

            ['PRL008', 'Sleeping Bag', 'Perlengkapan Tidur', 15000, 15],
            ['PRL009', 'Sleeping Matras Camping', 'Perlengkapan Tidur', 10000, 20],
            ['PRL010', 'Hammock', 'Perlengkapan Tidur', 15000, 8],

            ['PRL011', 'Kompor Portable', 'Peralatan Memasak', 20000, 10],
            ['PRL012', 'Nesting Set', 'Peralatan Memasak', 15000, 12],
            ['PRL013', 'Cooking Set', 'Peralatan Memasak', 25000, 6],

            ['PRL014', 'Trekking Pole', 'Peralatan Hiking', 15000, 10],
            ['PRL015', 'Sepatu Hiking', 'Peralatan Hiking', 30000, 8],
            ['PRL016', 'Jas Hujan Outdoor', 'Peralatan Hiking', 10000, 15],

            ['PRL017', 'P3K Outdoor', 'Perlengkapan Keselamatan', 15000, 5],
            ['PRL018', 'Peluit Survival', 'Perlengkapan Keselamatan', 5000, 20],

            ['PRL019', 'Headlamp LED', 'Peralatan Penerangan', 10000, 15],
            ['PRL020', 'Senter LED', 'Peralatan Penerangan', 8000, 12],
        ];

        foreach ($data as $item) {
            $kategori = Kategori::where('name', $item[2])->first();

            if (! $kategori) {
                continue;
            }

            Peralatan::updateOrCreate(
                ['kode_peralatan' => $item[0]],
                [
                    'nama_peralatan' => $item[1],
                    'kategori_id' => $kategori->id,
                    'harga_sewa' => $item[3],
                    'stok' => $item[4],
                    'kondisi' => 'Baik',
                    'keterangan' => 'Peralatan outdoor siap disewakan.',
                ]
            );
        }
    }
}
