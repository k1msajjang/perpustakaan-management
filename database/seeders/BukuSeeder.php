<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bukus')->insert([
            [
                'judul' => 'Laravel Dasar',
                'penulis' => 'Chaeyoung',
                'tahun_terbit' => 2021,
                'kategori_id' => 16,
                'stok' => 5,
            ],
            [
                'judul' => 'PHP OOP',
                'penulis' => 'Haewon',
                'tahun_terbit' => 2020,
                'kategori_id' => 18,
                'stok' => 3,
            ],
            [
                'judul' => 'Komik Naruto',
                'penulis' => 'Kishimoto',
                'tahun_terbit' => 2015,
                'kategori_id' => 18,
                'stok' => 7,
            ],
            [
                'judul' => 'Database MySQL',
                'penulis' => 'Wonhee',
                'tahun_terbit' => 2019,
                'kategori_id' => 17,
                'stok' => 4,
            ],
            [
                'judul' => 'Web Design',
                'penulis' => 'Lee Jeean',
                'tahun_terbit' => 2022,
                'kategori_id' => 16,
                'stok' => 6,
            ],
        ]);
    }
}
