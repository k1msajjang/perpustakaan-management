<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama' => 'Andi',
                'nis' => '1001',
                'kelas' => 'X-A',
                'jurusan' => 'RPL',
            ],
            [
                'nama' => 'Budi',
                'nis' => '1002',
                'kelas' => 'X-B',
                'jurusan' => 'TKJ',
            ],
            [
                'nama' => 'Citra',
                'nis' => '1003',
                'kelas' => 'XI-A',
                'jurusan' => 'RPL',
            ],
            [
                'nama' => 'Dina',
                'nis' => '1004',
                'kelas' => 'XI-B',
                'jurusan' => 'MM',
            ],
            [
                'nama' => 'Eko',
                'nis' => '1005',
                'kelas' => 'XII-A',
                'jurusan' => 'RPL',
            ],
        ]);
    }
}
