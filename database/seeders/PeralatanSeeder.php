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
            ['PRL001', 'Tenda Kapasitas 2 Orang', 'Tenda', 35000, 10, 'peralatan/tenda.jpg'],
            ['PRL002', 'Tenda Kapasitas 4 Orang', 'Tenda', 50000, 8, 'peralatan/tenda.jpg'],
            ['PRL003', 'Tenda Kapasitas 6 Orang', 'Tenda', 75000, 5, 'peralatan/tenda.jpg'],

            ['PRL004', 'Carrier 40 Liter', 'Tas dan Carrier', 25000, 10, 'peralatan/tas.jpg'],
            ['PRL005', 'Carrier 60 Liter', 'Tas dan Carrier', 35000, 8, 'peralatan/tas.jpg'],
            ['PRL006', 'Daypack 20 Liter', 'Tas dan Carrier', 15000, 7, 'peralatan/tas.jpg'],
            ['PRL007', 'Hidropack 20 Liter', 'Tas dan Carrier', 10000, 9, 'peralatan/tas.jpg'],

            ['PRL008', 'Sleeping Bag', 'Perlengkapan Tidur', 15000, 15, 'peralatan/perlengkapan_tidur.jpg'],
            ['PRL009', 'Sleeping Matras Camping', 'Perlengkapan Tidur', 10000, 20, 'peralatan/perlengkapan_tidur.jpg'],
            ['PRL010', 'Hammock', 'Perlengkapan Tidur', 15000, 8, 'peralatan/perlengkapan_tidur.jpg'],

            ['PRL011', 'Kompor Portable', 'Peralatan Memasak', 20000, 10, 'peralatan/peralatan_masak.jpg'],
            ['PRL012', 'Nesting Set', 'Peralatan Memasak', 15000, 12, 'peralatan/peralatan_masak.jpg'],
            ['PRL013', 'Cooking Set', 'Peralatan Memasak', 25000, 6, 'peralatan/peralatan_masak.jpg'],

            ['PRL014', 'Trekking Pole', 'Peralatan Hiking', 15000, 10, 'peralatan/peralatan_hiking.jpg'],
            ['PRL015', 'Sepatu Hiking', 'Peralatan Hiking', 30000, 8, 'peralatan/peralatan_hiking.jpg'],
            ['PRL016', 'Jas Hujan Outdoor', 'Peralatan Hiking', 10000, 15, 'peralatan/peralatan_hiking.jpg'],

            ['PRL017', 'P3K Outdoor', 'Perlengkapan Keselamatan', 15000, 5, 'peralatan/keselamatan.jpg'],
            ['PRL018', 'Peluit Survival', 'Perlengkapan Keselamatan', 5000, 20, 'peralatan/keselamatan.jpg'],

            ['PRL019', 'Headlamp LED', 'Peralatan Penerangan', 10000, 15, 'peralatan/hadlamp.jpg'],
            ['PRL020', 'Senter LED', 'Peralatan Penerangan', 8000, 12, 'peralatan/hadlamp.jpg'],
        ];

        foreach ($data as $item) {
            $kategori = Kategori::where('name', $item[2])->first();

            if (! $kategori) {
                continue;
            }

            Peralatan::updateOrCreate(
                ['kode_peralatan' => $item[0]],
                [
                    // Menambahkan kategori id
                    'kategori_id' => $kategori->id,

                    'nama_peralatan' => $item[1],
                    // 'kategori' => $kategori->name,

                    'harga_sewa' => $item[3],
                    'stok' => $item[4],
                    'gambar' => $item[5],
                    'kondisi' => 'Baik',
                    'keterangan' => 'Peralatan outdoor siap disewakan.',
                ]
            );
        }
    }
}
