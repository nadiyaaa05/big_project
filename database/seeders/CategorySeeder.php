<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Tenda',
            'Tas dan Carrier',
            'Perlengkapan Tidur',
            'Peralatan Memasak',
            'Peralatan Hiking',
            'Perlengkapan Keselamatan',
            'Peralatan Penerangan',
        ];

        foreach ($data as $nama) {
            Kategori::updateOrCreate(
                ['name' => $nama]
            );
        }

        $this->command->info('7 kategori berhasil ditambahkan.');

    }
}
