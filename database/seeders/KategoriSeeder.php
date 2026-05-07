<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->truncate();
        DB::table('kategoris')->insert([
            [
                'nama_kategori' => 'Novel',
                'keterangan' => 'Buku cerita',
            ],
            [
                'nama_kategori' => 'Pelajaran',
                'keterangan' => 'Buku sekolah',
            ],
            [
                'nama_kategori' => 'Komik',
                'keterangan' => 'Buku bergambar',
            ],
        ]);
    }
}
