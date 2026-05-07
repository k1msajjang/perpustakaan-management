# 📚 Sistem Perpustakaan Digital
**Laravel 11 · Multi-Role Auth · Auto Denda · UTC+8**

---

## Daftar Isi

1. [Gambaran Sistem](#1-gambaran-sistem)
2. [Tech Stack](#2-tech-stack)
3. [Struktur Database](#3-struktur-database)
4. [Struktur File Proyek](#4-struktur-file-proyek)
5. [Setup & Instalasi](#5-setup--instalasi)
6. [Sistem Login & Role](#6-sistem-login--role)
7. [Sistem Denda](#7-sistem-denda)
8. [Sistem Keamanan](#8-sistem-keamanan)
9. [Routes Lengkap](#9-routes-lengkap)
10. [Dummy Credentials](#10-dummy-credentials)
11. [Alur Penggunaan](#11-alur-penggunaan)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. Gambaran Sistem

Sistem manajemen perpustakaan sekolah berbasis web dengan tiga jenis pengguna: **Admin**, **Petugas**, dan **Siswa**. Sistem menangani seluruh siklus peminjaman buku — dari input peminjaman, tracking keterlambatan, perhitungan denda otomatis, hingga pencatatan pembayaran.

### Fitur Utama

| Fitur | Keterangan |
|-------|-----------|
| Multi-role login | Admin · Petugas · Siswa dengan redirect berbeda |
| CRUD lengkap | Buku, Kategori, Siswa, Peminjaman, User |
| Batas kembali fleksibel | Siswa/petugas pilih tanggal, maks. 7 hari |
| Denda otomatis | Rp 3.000/hari, mulai H+1, sinkron tiap halaman dibuka |
| Pembayaran denda | Tunai / Transfer, jumlah dikunci dari server |
| Clear status (admin) | Admin bisa clear peminjaman jika siswa bayar langsung di perpus |
| Laporan denda | Outstanding + terkumpul, admin only |
| Portal siswa | Dashboard, katalog + pinjam buku, riwayat |
| Timezone WITA | Semua waktu UTC+8 (Asia/Makassar) |
| Keamanan | Middleware role, session regenerate, CSRF, guard duplikat |

---

## 2. Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | PHP 8.2+, Laravel 11 |
| Frontend | Blade Templates, CSS inline (tanpa Tailwind dependency) |
| Database | MySQL / MariaDB |
| Build tool | Vite (opsional — CSS sudah inline) |
| Timezone | Asia/Makassar (WITA, UTC+8) |

---

## 3. Struktur Database

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| name | varchar | Nama lengkap |
| email | varchar unique | Untuk login admin/petugas |
| password | varchar | Bcrypt hash |
| role | enum | `admin` / `petugas` / `siswa` |
| siswa_id | bigint FK nullable | Terhubung ke tabel siswas (role siswa) |

### Tabel `siswas`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| nama | varchar | Nama lengkap siswa |
| nis | varchar unique | Nomor Induk Siswa — dipakai untuk login |
| kelas | varchar | Cth: X, XI, XII |
| jurusan | varchar | Cth: RPL, TKJ |

### Tabel `kategoris`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| nama_kategori | varchar | Cth: Fiksi, Sains |
| keterangan | text nullable | Deskripsi kategori |

### Tabel `bukus`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| judul | varchar | Judul buku |
| penulis | varchar | Nama penulis |
| tahun_terbit | integer | Tahun terbit |
| kategori_id | bigint FK | Relasi ke kategoris |
| stok | integer | Jumlah eksemplar tersedia |

### Tabel `peminjamans`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| siswa_id | bigint FK | Relasi ke siswas |
| buku_id | bigint FK | Relasi ke bukus |
| user_id | bigint FK | Petugas yang mencatat |
| tanggal_pinjam | date | Tanggal mulai pinjam |
| batas_kembali | date | Deadline pengembalian (maks. +7 hari) |
| tanggal_kembali | date nullable | Tanggal aktual dikembalikan |
| denda | integer default 0 | Denda dalam Rupiah (auto-update) |
| status | enum | `dipinjam` / `dikembalikan` |

### Tabel `pembayarans`
| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint PK | |
| peminjaman_id | bigint FK | Relasi ke peminjamans |
| jumlah_bayar | integer | Nominal yang dibayar |
| tanggal_bayar | date | Tanggal pembayaran |
| status | enum | `belum_bayar` / `lunas` |
| keterangan | text nullable | Cth: "Tunai · Dibayar wali" |

---

## 4. Struktur File Proyek

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php             Login, logout, redirect by role
│   │   ├── BukuController.php             CRUD buku
│   │   ├── KategoriController.php         CRUD kategori
│   │   ├── SiswaController.php            CRUD siswa
│   │   ├── PeminjamanController.php       CRUD + auto batas_kembali + clearStatus + pinjam (siswa)
│   │   ├── PembayaranController.php       Bayar denda + kembalikan buku
│   │   ├── DendaController.php            Laporan denda (admin only)
│   │   ├── UserController.php             CRUD user (admin only)
│   │   ├── PerpusController.php           Dashboard admin/petugas
│   │   └── SiswaDashboardController.php   Portal siswa
│   └── Middleware/
│       ├── RoleMiddleware.php             role:admin / role:admin,petugas / role:siswa
│       └── RedirectBasedOnRole.php        Redirect sesuai role jika sudah login
│
├── Models/
│   ├── Buku.php
│   ├── Kategori.php
│   ├── Peminjaman.php                     Delegate hitungDenda/isTerlambat ke DendaService
│   ├── Pembayaran.php
│   ├── Siswa.php
│   └── User.php                           isAdmin(), isPetugas(), isSiswa()
│
└── Services/
    └── DendaService.php                   SINGLE SOURCE OF TRUTH untuk semua logika denda

resources/views/
├── auth/
│   └── login.blade.php                   Custom login — 3 tab role + dummy credentials
├── layout/
│   └── master.blade.php                  Layout admin/petugas (sidebar + topbar + logout)
├── siswa-panel/
│   ├── layout.blade.php                  Layout portal siswa
│   ├── dashboard.blade.php               Ringkasan + pinjaman aktif siswa
│   ├── katalog.blade.php                 Tabel buku + date picker batas kembali + tombol pinjam
│   └── riwayat.blade.php                 Histori peminjaman siswa
├── buku/                                 index · create · edit
├── kategori/                             index · create · edit
├── siswa/                                index · create · edit
├── peminjaman/                           index · create · edit  (tombol Bayar/Kembalikan/Clear)
├── pembayaran/                           index (outstanding + riwayat) · create (form bayar)
├── denda/
│   └── index.blade.php                   Laporan denda admin
├── user/                                 index · create · edit
└── dashboard.blade.php                   Dashboard utama

routes/
└── web.php                               Semua route dengan middleware per group

database/
├── migrations/
│   ├── ..._add_denda_to_peminjamans_table.php
│   ├── ..._create_pembayarans_table.php
│   └── ..._add_siswa_id_to_users_table.php
└── seeders/
    └── DatabaseSeeder.php                Admin, petugas, 3 siswa, kategori, buku dummy

bootstrap/
└── app.php                               Registrasi middleware alias

config/
└── app.php                               timezone: Asia/Makassar
```

---

## 5. Setup & Instalasi

### Requirements
- PHP 8.2+
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk Vite)

### Langkah-langkah

**1. Install dependencies**
```bash
composer install
npm install   # opsional
```

**2. Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_TIMEZONE=Asia/Makassar

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

**3. Set timezone di config**

Buka `config/app.php`, cari dan ubah:
```php
'timezone' => 'Asia/Makassar',
```

**4. Jalankan migration & seeder**
```bash
php artisan migrate
php artisan db:seed
```

**5. Daftarkan middleware**

Di `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})
```

**6. Jalankan server**
```bash
php artisan serve
# buka http://localhost:8000/login
```

---

## 6. Sistem Login & Role

### Tiga Role

| Role | Login dengan | Redirect setelah login | Akses |
|------|-------------|----------------------|-------|
| **Admin** | Email + Password | `/` dashboard | Semua fitur + User management + Laporan denda + Clear status |
| **Petugas** | Email + Password | `/` dashboard | Buku, kategori, siswa, peminjaman, pembayaran |
| **Siswa** | NIS + Password | `/portal/dashboard` | Dashboard sendiri, katalog, riwayat, pinjam buku |

### Login Flow
```
Buka /login
    ↓
Pilih tab role (Admin / Petugas / Siswa)
    ↓
Siswa   → input NIS + password
Staff   → input Email + password
    ↓
AuthController::login()
    ↓
Siswa:  cari Siswa by NIS → cari User by siswa_id → Hash::check()
Staff:  Auth::attempt(['email', 'password', 'role'])
    ↓
session()->regenerate()    ← cegah session fixation
    ↓
Redirect: Siswa → /portal/dashboard
          Admin/Petugas → /dashboard
```

### Logout
Klik **→ Logout** di sidebar bawah. Proses:
```php
Auth::logout()
session()->invalidate()
session()->regenerateToken()
redirect('/login')
```

---

## 7. Sistem Denda

### Aturan Bisnis

| Parameter | Nilai |
|-----------|-------|
| Lama pinjam default | 7 hari |
| Batas kembali | Dipilih siswa/petugas, maks. 7 hari dari tanggal pinjam |
| Denda mulai | **H+1** setelah batas_kembali |
| Tarif | **Rp 3.000 / hari** |
| Denda maksimum | Rp 150.000 (50 hari) |
| Timezone | WITA / UTC+8 |

### Contoh Perhitungan

```
Tanggal pinjam  : 20 Apr 2025
Batas kembali   : 25 Apr 2025  (dipilih siswa, maks. 27 Apr)
Hari ini        : 28 Apr 2025

Hari terlambat  : 28 Apr - 25 Apr = 3 hari
Denda           : 3 × Rp 3.000  = Rp 9.000
```

```
Hari ini = 25 Apr → denda Rp 0   (masih dalam batas)
Hari ini = 26 Apr → denda Rp 3.000  (H+1, hari pertama denda)
Hari ini = 27 Apr → denda Rp 6.000
```

### DendaService — API

File: `app/Services/DendaService.php`

```php
// Hitung denda aktual (tidak simpan ke DB)
DendaService::hitung(Peminjaman $p): int

// Hitung + update kolom denda di DB kalau berubah
// Dipanggil setiap PeminjamanController::index() dibuka
DendaService::sinkron(Peminjaman $p): int

// Cek apakah terlambat
DendaService::isTerlambat(Peminjaman $p): bool

// Berapa hari terlambat
DendaService::hariTerlambat(Peminjaman $p): int

// Apakah denda sudah lunas
DendaService::sudahLunas(Peminjaman $p): bool

// Apakah siswa punya denda outstanding (untuk blokir pinjam baru)
DendaService::punyaDendaOutstanding(int $siswaId): bool

// Total denda seluruh sistem yang belum dibayar
DendaService::totalOutstanding(): int

// Total denda yang sudah terkumpul
DendaService::totalTerkumpul(): int

// Format Rupiah: "Rp 3.000"
DendaService::formatRupiah(int $amount): string

// Carbon::today() dengan timezone WITA
DendaService::today(): Carbon

// Carbon::now() dengan timezone WITA
DendaService::now(): Carbon
```

### Alur Denda Otomatis

```
Setiap kali /peminjaman dibuka:
    PeminjamanController::index()
        → loop semua peminjaman
        → DendaService::sinkron($p)
            → hitung denda berdasarkan hari ini (WITA)
            → kalau berbeda dari DB → $p->save()
    ↓
Kolom denda di DB selalu up-to-date

Tampilan di index:
    - Denda > 0 + belum lunas → badge merah + tombol "💰 Bayar Denda"
    - Belum terlambat          → tombol "✓ Kembalikan"
    - Admin only               → tombol "🔑 Clear"
```

### Alur Pembayaran

```
Petugas/Admin klik "💰 Bayar Denda"
    ↓
PembayaranController::create()
    → sinkron denda terkini
    → tampil form (jumlah READONLY, pilih metode)
    ↓
Submit form
    ↓
PembayaranController::store()
    → ambil denda DARI SERVER (tidak dari input user)
    → buat record Pembayaran status: lunas
    → update Peminjaman: status=dikembalikan, tanggal_kembali=today
    → buku->stok++
    ↓
Redirect ke /pembayaran dengan pesan sukses
```

---

## 8. Sistem Keamanan

### Middleware Stack

```
Request
    ↓ auth          → cek session, redirect /login jika belum login
    ↓ role:xxx      → cek role user vs yang diizinkan
    ↓ Controller
```

### Route Protection

| Route Group | Middleware | Siapa yang bisa akses |
|------------|-----------|----------------------|
| `/login`, `/` | `guest` | Belum login saja |
| `/logout` | `auth` | Siapa saja yang login |
| `/user/*`, `/denda`, `/peminjaman/*/clear` | `auth` + `role:admin` | Admin saja |
| `/`, `/buku/*`, `/kategori/*`, `/siswa/*`, `/peminjaman/*`, `/pembayaran/*` | `auth` + `role:admin,petugas` | Admin + Petugas |
| `/portal/*` | `auth` + `role:siswa` | Siswa saja |

### Behavior Akses Ditolak

| Siapa | Coba akses | Hasil |
|-------|-----------|-------|
| Siswa | `/dashboard` atau route admin | Redirect ke `/portal/dashboard` |
| Petugas | `/user` atau `/denda` | 403 Forbidden |
| Admin/Petugas | `/portal/*` | Redirect ke `/dashboard` |
| Belum login | Route manapun | Redirect ke `/login` |

### Proteksi Lain

| Proteksi | Implementasi |
|----------|-------------|
| Session fixation | `session()->regenerate()` setelah login |
| CSRF | `@csrf` di semua form |
| Session invalidate saat logout | `session()->invalidate()` |
| Token regenerate saat logout | `session()->regenerateToken()` |
| Stok buku | Cek `stok > 0` sebelum boleh dipinjam |
| Duplikat peminjaman | Cek exist sebelum buat record baru |
| Blokir siswa berdenda | `punyaDendaOutstanding()` di `pinjam()` |
| Jumlah bayar dikunci | Diambil dari `DendaService::hitung()`, bukan dari `$request` |
| Batas tanggal kembali | Validasi server: `before_or_equal` tanggal_pinjam + 7 hari |
| Clear status | Hanya admin, ada konfirmasi dialog |

---

## 9. Routes Lengkap

### Public
```
GET  /login         Halaman login
POST /login         Proses login
POST /logout        Logout
```

### Admin + Petugas
```
GET  /                          Dashboard
GET  /buku                      Daftar buku
GET  /buku/create               Form tambah buku
POST /buku                      Simpan buku
GET  /buku/{id}/edit            Form edit buku
PUT  /buku/{id}                 Update buku
DEL  /buku/{id}                 Hapus buku
     /kategori/*                CRUD kategori (sama polanya)
     /siswa/*                   CRUD siswa
     /peminjaman/*              CRUD peminjaman
GET  /pembayaran                Halaman pembayaran (outstanding + riwayat)
GET  /pembayaran/{id}/bayar     Form bayar denda
POST /pembayaran/{id}/bayar     Proses pembayaran
POST /pembayaran/{id}/kembalikan Kembalikan buku tanpa denda
```

### Admin Only
```
     /user/*                    CRUD user
GET  /denda                     Laporan denda
POST /peminjaman/{id}/clear     Clear status (bayar langsung di perpus)
```

### Siswa (prefix /portal)
```
GET  /portal/dashboard          Dashboard siswa
GET  /portal/katalog            Katalog buku + date picker + tombol pinjam
GET  /portal/riwayat            Riwayat peminjaman siswa
POST /portal/pinjam/{buku}      Pinjam buku (dengan batas_kembali)
```

---

## 10. Dummy Credentials

Diisi otomatis oleh `DatabaseSeeder`. Jalankan `php artisan db:seed`.

| Role | Login | Password |
|------|-------|----------|
| Admin | `admin@perpus.com` | `password` |
| Petugas | `petugas@perpus.com` | `password` |
| Siswa 1 — Budi Santoso | NIS: `10001` | `password` |
| Siswa 2 — Siti Rahayu | NIS: `10002` | `password` |
| Siswa 3 — Andi Prasetyo | NIS: `10003` | `password` |

> Login page sudah ada tombol **"Isi"** di kotak Dummy Credentials — klik langsung mengisi form.

---

## 11. Alur Penggunaan

### A. Petugas — Input Peminjaman Baru

1. Login sebagai petugas
2. Sidebar → **Peminjaman** → **+ Tambah Peminjaman**
3. Pilih siswa, buku, petugas
4. Pilih **Tanggal Pinjam**
5. Pilih **Batas Kembali** — date picker otomatis set max = tanggal pinjam + 7 hari
6. Klik **Simpan** → stok buku berkurang otomatis

### B. Petugas — Kembalikan Buku (Tepat Waktu)

1. Halaman **Peminjaman**
2. Baris yang masih dipinjam (belum terlambat) → klik **✓ Kembalikan**
3. Konfirmasi → status `dikembalikan`, stok +1

### C. Petugas — Proses Denda (Terlambat)

1. Halaman **Peminjaman** — baris terlambat otomatis berwarna merah
2. Klik **💰 Bayar Denda**
3. Halaman bayar tampil: nama siswa, buku, hari terlambat, total denda (dikunci)
4. Pilih metode (Tunai / Transfer), isi keterangan opsional
5. Klik **Konfirmasi** → denda tercatat, buku dikembalikan, stok +1

### D. Admin — Clear Status (Bayar Langsung di Perpus)

Gunakan ini jika siswa sudah membayar atau mengembalikan buku langsung tanpa melalui sistem digital.

1. Halaman **Peminjaman**
2. Tombol **🔑 Clear** (ungu, muncul hanya untuk admin)
3. Dialog konfirmasi → klik OK
4. Status otomatis `dikembalikan`, denda tercatat sebagai lunas, stok +1
5. Keterangan otomatis: `"Dibayar langsung di perpus (admin: NamaAdmin)"`

### E. Siswa — Pinjam Buku dari Portal

1. Login dengan NIS + password
2. Sidebar → **Katalog Buku**
3. Temukan buku yang ingin dipinjam
4. Pilih **Batas Kembali** dari date picker di kolom kanan (maks. 7 hari dari hari ini)
5. Klik **📖 Pinjam** → dialog konfirmasi tampil batas kembali
6. Konfirmasi → peminjaman tercatat

> Jika siswa masih memiliki denda yang belum dibayar, sistem akan menolak peminjaman baru.

### F. Siswa — Lihat Riwayat & Denda

1. Sidebar → **Riwayat Pinjam**
2. Tabel menampilkan semua histori: tanggal pinjam, batas kembali, tanggal kembali, denda, status
3. Denda yang masih berjalan ditampilkan di **Dashboard** siswa secara real-time

### G. Admin — Lihat Laporan Denda

1. Login sebagai admin
2. Sidebar → **💰 Laporan Denda**
3. Halaman menampilkan:
   - Total outstanding (belum dibayar)
   - Total terkumpul (sudah lunas)
   - Tabel kasus aktif per siswa
   - Riwayat pembayaran lunas

---

## 12. Troubleshooting

### Denda tidak muncul / tidak update
- Buka halaman **Peminjaman** — denda di-sinkron otomatis setiap halaman ini dibuka
- Pastikan `config/app.php` timezone sudah `Asia/Makassar`
- Jalankan `php artisan config:clear`

### Error "The batas kembali field is required"
- Pastikan kamu memakai view `katalog.blade.php` terbaru yang sudah ada date picker
- View lama tidak punya input `batas_kembali` — harus diganti

### Siswa tidak bisa pinjam buku
Kemungkinan penyebab:
1. Stok buku 0
2. Siswa masih meminjam buku yang sama
3. Siswa masih punya denda outstanding — hubungi petugas untuk menyelesaikan dulu

### Login siswa gagal
- Pastikan NIS yang diinput tepat (case-sensitive)
- Pastikan tabel `users` punya record dengan `role=siswa` dan `siswa_id` terisi
- Jalankan ulang seeder: `php artisan db:seed --class=DatabaseSeeder`

### Timezone masih UTC
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```
Lalu restart server: `php artisan serve`

### 403 Forbidden setelah login
- Middleware belum didaftarkan di `bootstrap/app.php`
- Pastikan ada: `'role' => \App\Http\Middleware\RoleMiddleware::class`

### Stok buku tidak bertambah setelah kembalikan
- Cek apakah `PembayaranController::kembalikan()` dipanggil (route yang benar)
- Pastikan relasi `peminjaman->buku` tidak null (buku belum dihapus)

---

*Sistem Perpustakaan Digital — SMK TI Bali Global Badung*