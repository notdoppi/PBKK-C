# Latihan 2.2 — Toko Online

**Nama (NRP):** Dwinanda Rakhish Baley (5025241198)  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Pertemuan 9  
**Framework:** CodeIgniter 4.7.7 (PHP 8.3 + MySQL 8.4)  

---

## 1. Deskripsi Proyek

Aplikasi **Toko Online** berbasis CodeIgniter 4 yang memisahkan antarmuka **Storefront Publik (Customer)** dan **Admin Panel** dengan role-based access control, keranjang belanja berbasis session, checkout invoice otomatis, serta manajemen barang & pesanan.

### Fitur Utama
1. **Storefront Publik (`Shop`)**:
   - Etalase produk responsif dengan filter kategori (`Elektronik`, `Pakaian Pria`, `Pakaian Wanita`, `Peralatan Olahraga`, `Aksesoris`).
   - Fitur pencarian produk (`?q=...`) dan halaman detail produk (`/barang/{id}`).
2. **Keranjang Belanja & Checkout (`Cart`)**:
   - Tambah ke keranjang, ubah kuantitas (tervalidasi terhadap stok), hapus item, dan kosongkan keranjang.
   - Halaman checkout dengan pilihan **Jasa Pengiriman** (JNE, J&T, SiCepat, GoSend) dan **Metode Pembayaran** (Transfer BCA/BRI/Mandiri, QRIS).
   - Pembuatan **Invoice** & detail **Pesanan** secara otomatis, pengurangan stok barang di database, serta halaman bukti pesanan (`/order/success/{id}`).
3. **Autentikasi Multi-Role (`Auth` + `AdminFilter`)**:
   - Login Admin (`role_id = 1`) dan Customer (`role_id = 2`), serta halaman Registrasi Customer (`/register`).
   - Proteksi seluruh route `/admin/*` menggunakan `App\Filters\AdminFilter`.
4. **Dashboard Admin (`Admin\Dashboard`, `Admin\Barang`, `Admin\Invoice`)**:
   - Statistik total barang, total invoice, total pendapatan, dan total user.
   - CRUD Data Barang lengkap dengan upload gambar produk (`public/uploads/barang/`).
   - Daftar Invoice & halaman Detail Invoice dengan fitur ubah status pesanan (`Menunggu Pembayaran` → `Diproses` → `Dikirim` → `Selesai`).

---

## 2. Skema Database (`db_tokoonline`)

Terdiri dari **4 tabel utama**:
- `users` (`id`, `nama`, `username`, `password`, `role_id`, `created_at`)
- `tb_barang` (`id_brg`, `nama_brg`, `keterangan`, `kategori`, `harga`, `stok`, `gambar`)
- `tb_invoice` (`id`, `nama`, `alamat`, `jasa_pengiriman`, `metode_pembayaran`, `tgl_pesan`, `batas_bayar`, `status`)
- `tb_pesanan` (`id`, `id_invoice` FK, `id_brg`, `nama_brg`, `jumlah`, `harga`)

Dump database tersedia di `database/db_tokoonline.sql`.

---

## 3. Daftar Route Utama

| Route | Controller | Akses |
| :--- | :--- | :--- |
| `/`, `/kategori/(:segment)`, `/barang/(:num)` | `Shop` | Publik |
| `/cart`, `/cart/add/(:num)`, `/cart/update`, `/cart/remove/(:num)`, `/cart/clear` | `Cart` | Publik |
| `/checkout`, `/checkout/process`, `/order/success/(:num)` | `Cart` | Publik |
| `/login`, `/register`, `/logout` | `Auth` | Publik |
| `/admin`, `/admin/barang/*`, `/admin/invoice/*` | `Admin\Dashboard`, `Admin\Barang`, `Admin\Invoice` | Filter `admin` (`role_id = 1`) |

---

## 4. Cara Menjalankan

1. Pastikan MySQL aktif dan database `db_tokoonline` sudah tersedia (atau import `database/db_tokoonline.sql`).
2. Jalankan migrasi & seeder:
   ```powershell
   php spark migrate
   php spark db:seed TokoOnlineSeeder
   ```
3. Jalankan server lokal:
   ```powershell
   php spark serve --port 8083
   ```
4. Buka `http://localhost:8083`
   - **Akun Admin:** `admin` / `admin123`
   - **Akun Customer:** `customer` / `customer123`

---

## 5. Hasil Pengujian

Seluruh alur publik dan admin telah diuji secara langsung:
- Etalase `/`, detail `/barang/1`, tambah keranjang `/cart/add/1`, `/cart`, `/checkout`, `/login`, dan `/register` merespons `200 OK`.
- Akses `/admin` tanpa login admin otomatis diarahkan ke `/login` oleh `AdminFilter`.
- Setelah login sebagai `admin`, halaman `/admin`, `/admin/barang`, `/admin/invoice`, dan `/admin/invoice/detail/1` merespons `200 OK`.
