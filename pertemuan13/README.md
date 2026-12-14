# Pertemuan 13: Pengenalan & Pembuatan Proyek Laravel

## 1. Deskripsi & Tujuan Proyek

Proyek pada **Pertemuan 13** merupakan latihan pengenalan dasar framework **Laravel** mulai dari proses instalasi proyek baru, konfigurasi lingkungan dan database bawaan, hingga implementasi routing dasar menggunakan dua pendekatan:

1. **Route Closure** pada endpoint `/halo` yang langsung mengembalikan teks `"halo, bro"`.
2. **Route ke Controller** pada endpoint `/halo-juga` yang diarahkan ke method `haloJuga()` di dalam `App\Http\Controllers\SiteController` untuk mengembalikan teks `"halo juga, bro"`.

---

## 2. Prasyarat & Lingkungan Pengembangan

Perangkat lunak yang digunakan untuk membangun dan menguji proyek ini:

| Komponen | Versi Teruji | Keterangan |
| :--- | :--- | :--- |
| **PHP** | `8.3.37` (Laragon) | Memenuhi syarat minimum Laravel (`^8.3`) |
| **Composer** | `2.10.3` | Dependency manager untuk instalasi Laravel & paket PHP |
| **Laravel Framework** | `13.46.0` | Kerangka kerja utama aplikasi web |
| **Database** | `SQLite` | Menggunakan file `database/database.sqlite` |
| **Web Server Lokal** | Artisan Dev Server | Berjalan pada `http://127.0.0.1:8000` |

---

## 3. Langkah-Langkah Pembuatan Proyek dari Awal

### Langkah 1: Verifikasi Instalasi PHP dan Composer

Pastikan PHP dan Composer sudah terpasang dan dapat diakses melalui terminal (PowerShell/CMD):

```powershell
php -v
composer --version
```

### Langkah 2: Membuat Proyek Laravel Baru

Masuk ke folder kerja (`PBKK-temp`), lalu buat proyek Laravel baru bernama `pertemuan13` menggunakan Composer:

```powershell
composer create-project laravel/laravel pertemuan13
cd pertemuan13
```

Saat perintah `composer create-project` dijalankan, skrip bawaan pada `composer.json` secara otomatis melakukan beberapa tahapan inisialisasi:
1. Mengunduh seluruh dependensi framework Laravel ke folder `vendor/`.
2. Menyalin `.env.example` menjadi `.env`.
3. Menjalankan `php artisan key:generate` untuk mengisi `APP_KEY`.
4. Membuat file database SQLite `database/database.sqlite`.
5. Menjalankan migrasi bawaan Laravel (`php artisan migrate`) untuk tabel `users`, `cache`, dan `jobs`.

Verifikasi versi Laravel yang terpasang:

```powershell
php artisan --version
# Output: Laravel Framework 13.46.0
```

### Langkah 3: Konfigurasi Environment & Cek Migrasi Database

Pastikan pengaturan dasar pada file `.env` sudah sesuai untuk pengembangan lokal:

```env
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
```

Cek status migrasi database dengan perintah:

```powershell
php artisan migrate:status
```

Hasil migrasi bawaan yang telah berjalan:
- `0001_01_01_000000_create_users_table` — Ran
- `0001_01_01_000001_create_cache_table` — Ran
- `0001_01_01_000002_create_jobs_table` — Ran

### Langkah 4: Memahami Struktur Direktori Utama

Berikut struktur direktori dan file utama yang terlibat dalam proyek ini:

```text
pertemuan13/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── Controller.php          # Base controller Laravel
│           └── SiteController.php      # Controller kustom untuk endpoint /halo-juga
├── bootstrap/
│   └── app.php                         # Konfigurasi routing, middleware, & exception
├── config/                             # File konfigurasi aplikasi
├── database/
│   ├── database.sqlite                 # File database SQLite lokal
│   └── migrations/                     # File migrasi tabel bawaan Laravel
├── public/
│   └── index.php                       # Entry point seluruh HTTP request
├── resources/
│   └── views/
│       └── welcome.blade.php           # Halaman bawaan untuk route /
├── routes/
│   └── web.php                         # Definisi seluruh route web
├── tests/
│   ├── Feature/ExampleTest.php         # Pengujian feature bawaan
│   └── Unit/ExampleTest.php            # Pengujian unit bawaan
├── .env                                # Konfigurasi environment lokal
├── artisan                             # CLI Laravel
├── composer.json                       # Daftar dependensi & skrip proyek
└── README.md                           # Laporan dokumentasi proyek
```

### Langkah 5: Membuat Controller `SiteController`

Buat controller baru bernama `SiteController` menggunakan Laravel Artisan CLI:

```powershell
php artisan make:controller SiteController
```

Perintah tersebut menghasilkan file `app/Http/Controllers/SiteController.php`. Kemudian tambahkan method `haloJuga()` yang mengembalikan string `'halo juga, bro'`:

```php
<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function haloJuga(): string
    {
        return 'halo juga, bro';
    }
}
```

### Langkah 6: Mendefinisikan Route pada `routes/web.php`

Buka file `routes/web.php`, lalu definisikan dua route baru di samping route default `/`:
- **`GET /halo`**: Menggunakan *closure* (fungsi anonim) untuk langsung mengembalikan `'halo bro'`.
- **`GET /halo-juga`**: Mengarahkan request ke `[SiteController::class, 'haloJuga']`.

Isi lengkap `routes/web.php`:

```php
<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Route::get('/halo', function () {
    return 'halo, bro';
});

Route::get('/halo-juga', [SiteController::class, 'haloJuga']);

```

### Langkah 7: Memeriksa Daftar Route

Verifikasi bahwa seluruh route telah terdaftar dengan benar oleh Laravel menggunakan:

```powershell
php artisan route:list
```

Route web yang aktif:
- `GET|HEAD /` -> `routes/web.php:6`
- `GET|HEAD halo` -> `routes/web.php:10`
- `GET|HEAD halo-juga` -> `SiteController@haloJuga`

### Langkah 8: Menjalankan Server Pengembangan

Jalankan server lokal Laravel pada host `127.0.0.1` port `8000`:

```powershell
php artisan serve
```

Server akan aktif di `http://127.0.0.1:8000`.

---

## 4. Daftar Endpoint & Hasil Pengujian

Pengujian dilakukan langsung pada server lokal (`php artisan serve`) serta melalui pengujian otomatis PHPUnit dan pemeriksaan gaya kode Laravel Pint:

| Method | URL | Handler | Output yang Diharapkan | Hasil Aktual | Status HTTP |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `http://127.0.0.1:8000/` | Closure (`view('welcome')`) | Halaman Welcome Laravel | Halaman Welcome tampil normal | `200 OK` |
| `GET` | `http://127.0.0.1:8000/halo` | Closure (`routes/web.php`) | `halo bro` | `halo bro` | `200 OK` |
| `GET` | `http://127.0.0.1:8000/halo-juga` | `SiteController@haloJuga` | `halo juga, bro` | `halo juga, bro` | `200 OK` |
