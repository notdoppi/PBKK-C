# ShopEase 

## 1. Gambaran Umum Aplikasi

ShopEase mendigitalisasi alur operasional toko online secara menyeluruh dengan memisahkan pengalaman pengguna ke dalam tiga peran utama (**Customer**, **Operator Toko**, dan **Administrator**):

- **Customer (Storefront):** Menjelajahi beranda dan katalog produk aktif (pencarian, filter kategori, pengurutan harga, pagination), melihat galeri detail produk, mengelola profil & buku alamat, mengelola keranjang belanja, melakukan checkout aman, mengunggah bukti pembayaran manual, memantau status & nomor resi pengiriman, hingga mengonfirmasi pesanan diterima.
- **Operator Toko:** Mengakses dashboard operasional, mengelola katalog produk, kategori, galeri gambar, dan stok persediaan (termasuk pemantauan stok rendah/habis), serta memproses pengemasan dan pembaruan kurir/nomor resi pengiriman untuk pesanan yang pembayarannya telah terverifikasi.
- **Administrator:** Memiliki seluruh akses operasional ditambah verifikasi pembayaran manual (approve/reject), pembatalan pesanan yang belum dibayar (dengan pengembalian stok otomatis), dashboard analitik (KPI & grafik Chart.js), laporan penjualan per periode/status dengan ekspor CSV, serta manajemen pengguna dan role.

---

## 2. Arsitektur & Teknologi

| Komponen | Spesifikasi |
| :--- | :--- |
| **Framework Backend** | CodeIgniter 4 (`v4.7.7`) dengan arsitektur MVC |
| **Bahasa & Runtime** | PHP `8.3.37` |
| **Database** | MySQL `8.4.3` (`db_shopease`, 12 tabel relasional InnoDB) |
| **Frontend & Visualisasi** | Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Chart.js `4.4.3` |
| **Keamanan Aplikasi** | Password Hashing (`PASSWORD_DEFAULT`), CSRF Protection Global, `SecureHeaders`, RBAC `AuthFilter`, Rate Limiting Login, Row Locking `FOR UPDATE`, `.htaccess` Upload Guard |
| **Pengujian Otomatis** | PHPUnit `10.5.67` (`8 tests, 137 assertions` – 100% lulus) |

### Alur Utama Sistem & Siklus Pesanan

```mermaid
flowchart LR
    A[Customer: Katalog & Detail] --> B[Keranjang Belanja]
    B --> C["Checkout (DB Transaction + Snapshot Harga)"]
    C --> D[Upload Bukti Pembayaran]
    D --> E{Admin: Verifikasi Pembayaran}
    E -->|Disetujui| F[Operator/Admin: Kemas & Input Kurir + Resi]
    E -->|Ditolak| D
    F --> G[Customer: Tracking & Konfirmasi Diterima]
    G --> H[Pesanan Selesai & Masuk Laporan Penjualan]
```

### Struktur Database Ringkas (`db_shopease`)
Database terdiri dari **12 tabel terintegrasi** dengan relasi foreign key dan kolom uang `DECIMAL(12,2)`:
- **Pengguna & Alamat:** `users`, `addresses`
- **Katalog & Media:** `categories`, `products`, `product_images`
- **Belanja & Transaksi:** `carts`, `cart_items`, `orders`, `order_items` (menyimpan snapshot nama & harga produk)
- **Pembayaran, Pengiriman & Audit:** `payments`, `shipments`, `order_status_logs`

---

## 3. Pemenuhan Kebutuhan PRD

Seluruh kebutuhan pada `PRD_ShopEase_CodeIgniter4.docx.md` telah terpenuhi:
- **Kebutuhan Fungsional (`FR-001` – `FR-020`):** Autentikasi, RBAC, CRUD kategori & produk, upload gambar, katalog + pencarian/filter/sorting/pagination, detail produk, keranjang, checkout, order & snapshot item, pembayaran manual + verifikasi, pengiriman + resi, riwayat pesanan, dashboard statistik, dan laporan penjualan.
- **Aturan Bisnis (`BR-001` – `BR-012`):** Proteksi checkout hanya customer login, produk nonaktif disembunyikan dari katalog, validasi stok server-side & row locking, perhitungan total mutlak di backend, isolasi pesanan per customer, pemisahan status pembayaran vs status pesanan, verifikasi bayar khusus admin, transaksi database atomik, pencegahan hapus fisik order berbayar, serta audit log perubahan status.
- **Acceptance Criteria (`AC-01` – `AC-14`):** Seluruh kriteria penerimaan terverifikasi lulus melalui suite PHPUnit dan pengujian server lokal.

---

## 4. Laporan Implementasi per Modul Hands-On

Penjelasan fitur dan implementasi teknis masing-masing modul pada aplikasi ShopEase tersedia pada folder `laporan/`:

1. **[Laporan_HOL_ShopEase_CodeIgniter4.md](laporan/Laporan_HOL_ShopEase_CodeIgniter4.md)** — Fitur dan implementasi sistem e-commerce ShopEase end-to-end (storefront, katalog, profil & alamat, keranjang, checkout atomik, pembayaran manual & verifikasi, pengiriman/resi, dashboard Chart.js, laporan CSV, dan manajemen pengguna).
2. **[Laporan_HOL_Authentication_System.md](laporan/Laporan_HOL_Authentication_System.md)** — Fitur dan implementasi sistem autentikasi, manajemen session, RBAC, `AuthFilter`, CSRF, dan rate limiting.
3. **[Laporan_HOL_Product_Management.md](laporan/Laporan_HOL_Product_Management.md)** — Fitur dan implementasi manajemen kategori & produk (CRUD), multi-image gallery, pencarian/filter/pagination, serta quick inventory update.

---

## 5. Tangkapan Layar Fitur Aplikasi

### 5.1 Storefront & Alur Belanja Customer

**Halaman Beranda (`/`)**  
![Halaman Beranda ShopEase](screenshots/01-home.png)

**Katalog Produk dengan Pencarian, Filter Kategori, Sorting & Pagination (`/catalog`)**  
![Katalog Produk ShopEase](screenshots/02-catalog.png)

**Detail Produk & Form Tambah ke Keranjang (`/product/1`)**  
![Detail Produk ShopEase](screenshots/03-product-detail.png)

**Halaman Login Pengguna (`/login`)**  
![Halaman Login ShopEase](screenshots/04-login.png)

**Keranjang Belanja Customer (`/cart`)**  
![Keranjang Belanja ShopEase](screenshots/05-cart.png)

**Checkout Pesanan & Pemilihan Alamat (`/checkout`)**  
![Checkout Pesanan ShopEase](screenshots/06-checkout.png)

**Detail, Pembayaran & Pelacakan Pesanan Customer (`/orders/{id}`)**  
![Detail Pesanan Customer ShopEase](screenshots/07-order-detail.png)

---

### 5.2 Panel Administrator & Operator Toko

**Dashboard Administrator – KPI, Grafik Penjualan Harian & Distribusi Status (`/admin`)**  
![Dashboard Administrator ShopEase](screenshots/08-admin-dashboard.png)

**Product Management & Inventory – Statistik, Filter Stok & Quick Stock Update (`/admin/products`)**  
![Product Management ShopEase](screenshots/09-admin-products.png)

**Verifikasi Pembayaran Manual oleh Administrator (`/admin/payments`)**  
![Verifikasi Pembayaran ShopEase](screenshots/10-admin-payments.png)

**Laporan Penjualan, Tren Harian & Export CSV (`/admin/reports`)**  
![Laporan Penjualan ShopEase](screenshots/11-admin-reports.png)

**Dashboard Operator Toko – Antrean Pengiriman & Peringatan Stok Rendah (`/operator`)**  
![Dashboard Operator ShopEase](screenshots/12-operator-dashboard.png)

---

## 6. Struktur Proyek

```text
ShopEase/
├── app/                                       # Config, Controllers, Models, Views, Filters, Database
├── database/db_shopease.sql                   # Export SQL database lengkap + seed data
├── public/                                    # Document root, CSS, placeholder, uploads/
├── tests/feature/ShopEaseFeatureTest.php      # Suite pengujian otomatis PHPUnit
├── screenshots/                               # Tangkapan layar fitur aplikasi (01–12)
├── laporan/                                   # Laporan implementasi per modul Hands-On
│   ├── Laporan_HOL_ShopEase_CodeIgniter4.md
│   ├── Laporan_HOL_Authentication_System.md
│   └── Laporan_HOL_Product_Management.md
├── .env                                       # Konfigurasi environment lokal
├── spark                                      # CLI CodeIgniter 4
├── README.md                                  # Laporan menyeluruh aplikasi
└── *.docx.md                                  # Dokumen PRD & Hands-On Lab acuan
```

---

## 7. Panduan Instalasi, Menjalankan, & Pengujian

### 7.1 Menjalankan di Lingkungan Lokal
1. Pastikan **PHP 8.1+** (`intl`, `mbstring`, `mysqli`, `gd`, `fileinfo`) dan **MySQL/MariaDB** berjalan pada port `3306`.
2. Buat database `db_shopease`:
   ```sql
   CREATE DATABASE IF NOT EXISTS db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Sesuaikan konfigurasi database di `.env` jika perlu, lalu jalankan migrasi dan seeder (atau impor langsung `database/db_shopease.sql`):
   ```bash
   php spark migrate
   php spark db:seed ShopEaseSeeder
   ```
4. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Akses aplikasi di browser melalui `http://localhost:8080`.

### 7.2 Akun Demo Bawaan
| Role | Email | Password | Panel Utama |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@shopease.com` | `Admin123!` | `/admin` |
| **Operator Toko** | `operator@shopease.com` | `Operator123!` | `/operator` |
| **Customer 1** | `budi@shopease.com` | `Customer123!` | `/`, `/account`, `/cart`, `/orders` |
| **Customer 2** | `siti@shopease.com` | `Customer123!` | `/`, `/account`, `/cart`, `/orders` |

### 7.3 Menjalankan Pengujian Otomatis
Pastikan database uji `db_shopease_test` telah dibuat di MySQL, kemudian jalankan:
```bash
php vendor/bin/phpunit --no-coverage tests/feature/ShopEaseFeatureTest.php --testdox
```

### 7.4 Ringkasan Deployment Produksi
- Set `CI_ENVIRONMENT = production` dan `app.baseURL` berbasis HTTPS pada `.env`.
- Arahkan **Document Root** web server ke direktori `public/`.
- Pastikan izin tulis aktif untuk `writable/` dan `public/uploads/`, serta eksekusi skrip di `public/uploads/` tetap diblokir melalui `.htaccess`.
