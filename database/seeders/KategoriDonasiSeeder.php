<?php

namespace Database\Seeders;

use App\Models\Kategori_donasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriDonasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori_donasi::create([
            'nama' => 'terkini',
        ]);
        Kategori_donasi::create([
            'nama' => 'zakat',
        ]);
        Kategori_donasi::create([
            'nama' => 'infaq',
        ]);
        Kategori_donasi::create([
            'nama' => 'waqaf',
        ]);
        Kategori_donasi::create([
            'nama' => 'program pilar',
        ]);
    }
}
