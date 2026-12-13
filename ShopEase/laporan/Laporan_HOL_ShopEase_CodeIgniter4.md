# Laporan Implementasi: Sistem E-Commerce ShopEase End-to-End

Dokumen ini menjelaskan fitur dan implementasi menyeluruh aplikasi **ShopEase** di luar modul autentikasi dan manajemen produk yang telah diuraikan terpisah, mencakup storefront customer, keranjang belanja, checkout & transaksi pesanan, verifikasi pembayaran manual, pengiriman, serta dashboard & laporan penjualan.

---

## 1. Fitur Utama yang Diimplementasikan

- **Storefront Publik & Katalog:** Beranda dengan hero banner, daftar kategori, produk terbaru, halaman Tentang Kami & Kontak, serta halaman katalog lengkap dengan pencarian, filter kategori, pengurutan harga/nama, dan pagination. Produk berstatus `tidak_tersedia` otomatis disembunyikan.
- **Detail Produk:** Galeri multi-gambar interaktif, informasi harga, ketersediaan stok, deskripsi, produk terkait, serta tombol tambah ke keranjang bagi customer yang login.
- **Profil & Buku Alamat Customer:** Halaman akun pribadi untuk memperbarui profil, menyimpan beberapa alamat pengiriman (beserta alamat utama), dan melihat ringkasan transaksi terakhir.
- **Keranjang Belanja (Shopping Cart):** Penambahan item dengan validasi stok, pembaruan kuantitas, penghapusan item, perhitungan subtotal & total otomatis, serta indikator jumlah barang di navbar.
- **Checkout & Pembuatan Pesanan Atomik:** Pemilihan alamat tersimpan atau input alamat baru, metode pembayaran manual, perhitungan ongkir & total di server, snapshot harga & nama produk, serta pengurangan stok dalam satu transaksi database.
- **Pembayaran Manual & Verifikasi Admin:** Customer mengunggah bukti transfer pada halaman detail pesanan; Administrator memeriksa bukti lalu menyetujui (`approve`) atau menolak (`reject`) dengan alasan.
- **Pengiriman, Resi & Pelacakan Pesanan:** Administrator/Operator memperbarui kurir, nomor resi, dan status pengiriman untuk pesanan terverifikasi; Customer dapat melacak nomor resi, melihat log perubahan status, dan mengonfirmasi pesanan diterima.
- **Dashboard Analitik, Laporan Penjualan & Manajemen Pengguna:** Dashboard KPI + grafik Chart.js (penjualan harian & distribusi status), daftar produk terlaris, dashboard operasional khusus Operator, laporan penjualan berdasarkan rentang tanggal & status lengkap dengan ekspor CSV, serta pengelolaan role pengguna oleh Admin.

---

## 2. Implementasi pada Aplikasi ShopEase

### 2.1 Struktur Database Inti (`app/Database/Migrations/`)
Selain `users`, `categories`, `products`, dan `product_images`, aplikasi menggunakan 8 tabel transaksional dan operasional berikut:
- **`carts` & `cart_items`:** Menyimpan keranjang unik per customer (`UNIQUE(id_user)`) dan daftar item (`UNIQUE(id_cart, id_product)`).
- **`addresses`:** Buku alamat pengiriman milik customer (`recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default`).
- **`orders` & `order_items`:** Menyimpan header pesanan (`order_number` unik, snapshot alamat penerima, `subtotal`, `shipping_cost`, `total`, `order_status`) dan rincian item dengan **snapshot `product_name` serta `price`** agar riwayat transaksi tidak berubah bila harga produk diperbarui di masa depan.
- **`payments`:** Menyimpan metode transfer, nominal, `proof_file`, `payment_status` (`unpaid`, `submitted`, `verified`, `rejected`), alasan penolakan, `verified_by`, dan `verified_at`.
- **`shipments`:** Menyimpan `courier`, `tracking_number`, `shipment_status` (`pending`, `packed`, `shipped`, `delivered`), `shipped_at`, `delivered_at`, dan `updated_by`.
- **`order_status_logs`:** Audit trail yang mencatat setiap transisi status pesanan (`old_status`, `new_status`, `changed_by`, `note`, `created_at`).

### 2.2 Storefront, Akun & Keranjang Belanja
- **`HomeController.php`:** Menangani `/`, `/about`, dan `/contact` (`GET`/`POST`) dengan layout `layouts/frontend.php`.
- **`ProductController.php`:**
  - `catalog()` (`GET /catalog`): Memfilter hanya `products.status = 'tersedia'` dan `categories.is_active = 1`, mendukung parameter `?q=`, `?category=`, `?sort=`, dan pagination 8 produk/halaman.
  - `detail($id)` (`GET /product/(:num)`): Menampilkan galeri produk aktif dan 4 produk terkait; mengembalikan 404 untuk produk nonaktif.
- **`AccountController.php` (`auth:customer`):** Mengelola `/account`, pembaruan profil (`/account/profile`), serta tambah/hapus buku alamat (`/account/addresses`).
- **`CartController.php` (`auth:customer`):** Mengelola `/cart`, `/cart/add`, `/cart/update/(:num)`, dan `/cart/remove/(:num)` dengan pengecekan kepemilikan keranjang, status aktif produk, dan batas stok tersedia.

### 2.3 Checkout & Manajemen Pesanan Customer
- **`CheckoutController.php` (`auth:customer`):**
  - `index()` (`GET /checkout`): Menampilkan daftar alamat tersimpan, ringkasan item keranjang, ongkir flat `Rp 15.000`, dan total pembayaran.
  - `process()` (`POST /checkout/process`): Menjalankan transaksi database (`$db->transBegin()`), mengunci baris produk menggunakan `SELECT * FROM products WHERE id_product = ? FOR UPDATE` untuk mencegah *overselling*, memvalidasi ulang status & stok, menghitung ulang subtotal dan grand total sepenuhnya dari harga database (mengabaikan manipulasi input browser), membuat `orders`, `order_items`, `payments`, `shipments`, `order_status_logs`, mengurangi `products.stock`, dan mengosongkan `cart_items`. Bila terjadi kendala, seluruh proses di-rollback otomatis.
- **`OrderController.php` (`auth:customer`):**
  - `index()` (`GET /orders`) & `detail($id)` (`GET /orders/(:num)`): Menampilkan riwayat dan detail pesanan hanya milik customer yang sedang login (`id_user === session('user_id')`).
  - `uploadPayment($id)` (`POST /orders/(:num)/upload-payment`): Memvalidasi format bukti bayar (`JPG`/`PNG`/`WEBP`, maks. 2 MB), menyimpan dengan nama acak di `public/uploads/payments/`, lalu memperbarui status pembayaran menjadi `submitted` dan pesanan menjadi `waiting_verification`.
  - `confirmReceived($id)` (`POST /orders/(:num)/confirm-received`): Mengubah pesanan berstatus `shipped` menjadi `completed` dan pengiriman menjadi `delivered`.

### 2.4 Operasional Admin & Operator
- **`Admin\PaymentController.php` (`auth:admin`):** Daftar pembayaran (`/admin/payments`), persetujuan pembayaran (`approve` -> `payment_status='verified'`, `order_status='processing'`), dan penolakan (`reject` -> `payment_status='rejected'`, `order_status='pending_payment'`).
- **`Admin\OrderController.php`:**
  - `index()`, `detail($id)`, dan `updateShipment($id)` (`auth:admin,operator`): Memungkinkan pembaruan kurir, nomor resi, dan status pengiriman hanya setelah pembayaran berstatus `verified`.
  - `cancel($id)` (`auth:admin`): Membatalkan pesanan yang belum dibayar (`pending_payment`/`waiting_verification`) dan mengembalikan stok produk dalam transaksi database tanpa menghapus fisik pesanan berbayar.
- **`Admin\DashboardController.php` (`auth:admin`):** Menyajikan 6 kartu statistik KPI, data grafik penjualan harian & distribusi status pesanan (Chart.js), top 5 produk terlaris, dan daftar transaksi terbaru.
- **`Operator\DashboardController.php` (`auth:operator`):** Menyajikan ringkasan pesanan yang perlu diproses/dikirim serta daftar produk dengan stok rendah (`<= 5`).
- **`Admin\ReportController.php` (`auth:admin`):** Laporan transaksi berdasarkan filter tanggal dan status, grafik tren penjualan harian, serta fitur unduh **Export CSV** (`/admin/reports?export=csv`).
- **`Admin\UserController.php` (`auth:admin`):** Pengelolaan role (`customer`/`operator`/`admin`) dan status aktif pengguna dengan proteksi agar admin tidak mengubah akunnya sendiri.

### 2.5 Seed Data & Dump Database
- `ShopEaseSeeder.php` menyiapkan 4 akun lintas role, 5 kategori, 16 produk beserta gambar PNG di `public/uploads/products/`, alamat customer, dan 4 transaksi contoh.
- Seluruh skema dan data awal juga diekspor ke `database/db_shopease.sql`.

---

## 3. Verifikasi

Seluruh alur end-to-end terverifikasi melalui pengujian otomatis PHPUnit (`tests/feature/ShopEaseFeatureTest.php`, **8 tests, 137 assertions — PASS**) serta pengecekan server lokal (`php spark serve` merespons `200 OK` pada seluruh halaman publik dan aset):
- Katalog menampilkan produk aktif dengan pencarian, filter kategori, dan pagination, sementara produk nonaktif tersembunyi dan mengembalikan 404 pada detail.
- Keranjang menolak kuantitas melebihi stok; checkout mengabaikan manipulasi harga dari browser, menyimpan snapshot harga yang benar, mengurangi stok, dan melakukan rollback bersih saat stok tidak mencukupi.
- Isolasi kepemilikan mencegah customer melihat pesanan milik customer lain; alur verifikasi pembayaran, input kurir & resi oleh Operator, konfirmasi diterima oleh Customer, pembatalan dengan pengembalian stok, dashboard, serta ekspor laporan CSV seluruhnya berjalan sesuai spesifikasi.
