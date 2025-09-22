<?php

namespace Database\Seeders;

use App\Models\Kategori_berita;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriBeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori_berita::create([
            'nama' => 'slider',
        ]);
        Kategori_berita::create([
            'nama' => 'info terkini',
        ]);
        Kategori_berita::create([
            'nama' => 'artikel',
        ]);
    }
}
