# Laporan Menyeluruh — Pertemuan 9: Pengenalan Framework CodeIgniter

**Nama:** Dwinanda Rakhish Baley  
**NRP:** 5025241198  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK C)  


---

## 1. Ringkasan Tugas & Struktur Direktori

Seluruh latihan pada tugas **PBKK-2 (Pengenalan Framework CodeIgniter)** dikerjakan menggunakan **CodeIgniter 4** dengan struktur direktori sebagai berikut:

```text
pertemuan9/
├── README.md                      
├── latihan1/                      
│   ├── README.md                  
│   └── database/db_tokobuah.sql
├── latihan2-1-siakad/             
│   ├── README.md                  
│   └── database/db_siakad.sql
└── latihan2-2-toko-online/        
    ├── README.md                 
    └── database/db_tokoonline.sql
```

| Proyek | Direktori | Database | Port Dev | Laporan Detail |
| :--- | :--- | :--- | :--- | :--- |
| **Latihan 1 (Modul 2.1–2.7): Tokobuah** | `latihan1/` | `db_tokobuah` | `8081` | [latihan1/README.md](latihan1/README.md) |
| **Latihan 2.1: Sistem Informasi Akademik (SIAKAD)** | `latihan2-1-siakad/` | `db_siakad` | `8082` | [latihan2-1-siakad/README.md](latihan2-1-siakad/README.md) |
| **Latihan 2.2: Toko Online** | `latihan2-2-toko-online/` | `db_tokoonline` | `8083` | [latihan2-2-toko-online/README.md](latihan2-2-toko-online/README.md) |

---

## 2. Ringkasan Implementasi Setiap Latihan

### A. Latihan 1 — Tokobuah (`latihan1/`)
Menggabungkan seluruh 7 tahapan tutorial ke dalam satu aplikasi terintegrasi:
1. **2.1 Instalasi & Konfigurasi CI:** Instalasi CodeIgniter 4.7.7 via Composer, konfigurasi `.env` & koneksi MySQL `db_tokobuah`, Migration & Seeder.
2. **2.2 Router & Controller:** Pemetaan route `/`, `/about`, `/contact` pada `Routes.php` ke controller `Home`.
3. **2.3 Bootstrap View:** Halaman publik (Beranda katalog buah, About, Contact) dengan layout Bootstrap 5.
4. **2.4 Template SBAdmin & Partials:** Struktur partial modular (`head`, `navbar`, `sidebar`, `breadcrumb`, `footer`, `modal`, `js`) pada `app/Views/admin/_partials/`.
5. **2.5 Model & CRUD:** `ProductModel` dan `Admin\Products` untuk tambah, lihat, ubah, dan hapus produk beserta validasi.
6. **2.6 Penanganan File Upload:** Upload foto produk dengan validasi MIME & ukuran file (`public/upload/product/`), penggantian foto, dan pembersihan file lama otomatis.
7. **2.7 Mengatur Akses User:** Sistem login/logout berbasis session (`Admin\Login`, `UserModel`) serta proteksi seluruh route `/admin/*` melalui `AuthFilter`.

### B. Latihan 2.1 — Sistem Informasi Akademik / SIAKAD (`latihan2-1-siakad/`)
Aplikasi manajemen akademik perguruan tinggi berbasis 8 tabel relasional (`users`, `jurusan`, `prodi`, `tahun_akademik`, `matakuliah`, `dosen`, `mahasiswa`, `krs`):
- Autentikasi admin menggunakan `Auth` & `AuthFilter`.
- CRUD Master Data: Jurusan/Fakultas, Program Studi, Mata Kuliah, Dosen, Mahasiswa, dan Tahun Akademik (termasuk aktivasi semester berjalan).
- Pengelolaan **KRS** per mahasiswa & semester, **Input Nilai** massal, serta kalkulasi otomatis **KHS (IPS)** dan **Transkrip Nilai (IPK)**.

### C. Latihan 2.2 — Toko Online (`latihan2-2-toko-online/`)
Aplikasi e-commerce lengkap berbasis 4 tabel (`users`, `tb_barang`, `tb_invoice`, `tb_pesanan`):
- **Storefront Publik:** Katalog produk, filter 5 kategori, pencarian barang, dan halaman detail barang.
- **Keranjang Belanja & Checkout:** Manajemen cart berbasis session, form pengiriman & metode pembayaran, pembuatan invoice + detail pesanan otomatis, dan pemotongan stok produk.
- **Multi-Role Auth & Admin Panel:** Login Admin/Customer, Registrasi Customer, proteksi area `/admin/*` dengan `AdminFilter`, CRUD Data Barang + Upload Gambar, serta manajemen status Invoice.

---

## 3. Panduan Menjalankan Seluruh Proyek

### Prasyarat
- PHP 8.1+ (teruji pada PHP 8.3.37 dengan ekstensi `intl`, `mbstring`, `mysqli`)
- MySQL / MariaDB aktif di `localhost:3306` (user `root`, password kosong)

### Langkah Cepat Menjalankan
1. Buat 3 database di MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS db_tokobuah;
   CREATE DATABASE IF NOT EXISTS db_siakad;
   CREATE DATABASE IF NOT EXISTS db_tokoonline;
   ```
2. Pada masing-masing direktori proyek, jalankan migrasi & seeder (atau import file `.sql` di folder `database/`):
   ```powershell
   # Latihan 1 (Port 8081)
   cd latihan1
   php spark migrate; php spark db:seed TokobuahSeeder
   php spark serve --port 8081

   # Latihan 2.1 - SIAKAD (Port 8082)
   cd ..\latihan2-1-siakad
   php spark migrate; php spark db:seed SiakadSeeder
   php spark serve --port 8082

   # Latihan 2.2 - Toko Online (Port 8083)
   cd ..\latihan2-2-toko-online
   php spark migrate; php spark db:seed TokoOnlineSeeder
   php spark serve --port 8083
   ```

### Akun Default Pengujian

| Proyek | Role | Username | Password |
| :--- | :--- | :--- | :--- |
| **Latihan 1 (Tokobuah)** | Admin | `admin` | `admin123` |
| **Latihan 2.1 (SIAKAD)** | Admin | `admin` | `admin123` |
| **Latihan 2.2 (Toko Online)** | Admin | `admin` | `admin123` |
| **Latihan 2.2 (Toko Online)** | Customer | `customer` | `customer123` |

---

## 4. Ringkasan Hasil Verifikasi

Ketiga aplikasi telah diuji secara langsung melalui `php spark serve` pada port `8081`, `8082`, dan `8083` dengan hasil **100% lulus**:
- Migrasi & seeder berjalan bersih tanpa error pada MySQL 8.4.
- Seluruh halaman publik, proteksi filter autentikasi (redirect tamu ke halaman login), login admin, CRUD, keranjang belanja, dan halaman detail merespons HTTP `200 OK` tanpa exception.
