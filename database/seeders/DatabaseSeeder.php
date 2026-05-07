<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Buku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@perpus.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Petugas ────────────────────────────────────────
        User::create([
            'name'     => 'Petugas Perpus',
            'email'    => 'petugas@perpus.com',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        // ── Kategori ───────────────────────────────────────
        $fiksi   = Kategori::create(['nama_kategori' => 'Fiksi',   'keterangan' => 'Novel dan cerita fiksi']);
        $sains   = Kategori::create(['nama_kategori' => 'Sains',   'keterangan' => 'Ilmu pengetahuan alam']);
        $sejarah = Kategori::create(['nama_kategori' => 'Sejarah', 'keterangan' => 'Buku sejarah dan budaya']);

        // ── Buku ───────────────────────────────────────────
        Buku::insert([
            ['judul' => 'Laskar Pelangi',       'penulis' => 'Andrea Hirata',   'tahun_terbit' => 2005, 'kategori_id' => $fiksi->id,   'stok' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Bumi Manusia',          'penulis' => 'Pramoedya A.T.',  'tahun_terbit' => 1980, 'kategori_id' => $fiksi->id,   'stok' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'Sapiens',               'penulis' => 'Yuval Noah Harari','tahun_terbit'=> 2011, 'kategori_id' => $sejarah->id, 'stok' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['judul' => 'A Brief History of Time','penulis'=> 'Stephen Hawking', 'tahun_terbit' => 1988, 'kategori_id' => $sains->id,   'stok' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Siswa + User akun siswa ────────────────────────
        $siswaDummy = [
            ['nama' => 'Budi Santoso',   'nis' => '10001', 'kelas' => 'X',   'jurusan' => 'RPL'],
            ['nama' => 'Siti Rahayu',    'nis' => '10002', 'kelas' => 'XI',  'jurusan' => 'TKJ'],
            ['nama' => 'Andi Prasetyo',  'nis' => '10003', 'kelas' => 'XII', 'jurusan' => 'RPL'],
        ];

        foreach ($siswaDummy as $data) {
            $siswa = Siswa::create($data);

            // Buat akun login untuk setiap siswa (NIS sebagai "email" unik)
            User::create([
                'name'      => $data['nama'],
                'email'     => $data['nis'] . '@siswa.perpus',  // internal dummy email
                'password'  => Hash::make('password'),
                'role'      => 'siswa',
                'siswa_id'  => $siswa->id,
            ]);
        }
    }
}