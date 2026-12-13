# Laporan Implementasi: Manajemen Produk & Kategori ShopEase

Dokumen ini menjelaskan fitur dan implementasi modul pengelolaan kategori, produk, galeri gambar, pencarian/filter, serta manajemen stok pada aplikasi **ShopEase**.

---

## 1. Fitur yang Diimplementasikan

- **Manajemen Kategori (CRUD):** Administrator dan Operator dapat menambah, melihat (beserta jumlah produk pada tiap kategori), mengubah, mengatur status aktif/nonaktif, serta menghapus kategori. Penghapusan kategori otomatis ditolak jika masih memiliki produk terkait.
- **Manajemen Produk (CRUD):** Pengelolaan data produk lengkap (nama, kategori, slug otomatis, deskripsi, harga, stok, dan status `tersedia`/`tidak_tersedia`).
- **Multi-Image Upload & Product Gallery:** Mendukung unggah banyak gambar sekaligus (`JPG`, `PNG`, `WEBP`, maks. 2 MB/file), pratinjau gambar langsung sebelum upload, pemilihan gambar utama (*primary image*), serta penghapusan gambar individual beserta file fisiknya.
- **Pencarian, Filter & Pagination:** Pencarian berdasarkan nama/deskripsi produk, filter kategori, filter kondisi stok (`Stok Rendah 1–5`, `Stok Habis 0`, `Tidak Tersedia`), dan pagination 10 item per halaman.
- **Quick Inventory Update & Ringkasan Produk:** Pembaruan stok cepat langsung pada tabel daftar produk dilengkapi 6 kartu ringkasan (Total Produk, Total Kategori, Tersedia, Tidak Tersedia, Stok Rendah, dan Stok Habis).

---

## 2. Implementasi pada Aplikasi ShopEase

### 2.1 Database (`categories`, `products`, `product_images`)
Didefinisikan dalam `app/Database/Migrations/2026-11-04-000001_CreateShopEaseSchema.php`:
- **`categories`:** `id_category` (PK), `name`, `slug` (Unique), `description`, `is_active`, `created_at`, `updated_at`.
- **`products`:** `id_product` (PK), `id_category` (FK -> `categories.id_category` dengan `ON UPDATE CASCADE ON DELETE RESTRICT`), `name`, `slug` (Unique), `description`, `price` (`DECIMAL(12,2)`), `stock` (`INT UNSIGNED`), `status` (`ENUM('tersedia','tidak_tersedia')`), `created_at`, `updated_at`.
- **`product_images`:** `id_image` (PK), `id_product` (FK -> `products.id_product` dengan `ON UPDATE CASCADE ON DELETE CASCADE`), `image`, `is_primary`, `created_at`.

### 2.2 Model (`app/Models/`)
- **`CategoryModel.php`:** Mengatur akses tabel `categories` (`id_category`, timestamps otomatis).
- **`ProductModel.php`:** Mengatur akses tabel `products` serta menyediakan helper `withCategoryAndImage()` untuk melakukan `JOIN` ke `categories` dan mengambil nama file gambar utama melalui subquery `ORDER BY is_primary DESC, id_image ASC LIMIT 1`.
- **`ProductImageModel.php`:** Mengelola penyimpanan, pemilihan gambar utama, dan penghapusan record gambar pada `product_images`.

### 2.3 Controller & Endpoint (`app/Controllers/Admin/`)
Seluruh route berada pada grup `admin` dengan filter `auth:admin,operator`:

**`CategoryController.php`**
- `GET /admin/categories` (`index`): Menampilkan seluruh kategori beserta jumlah produk (`LEFT JOIN products` + `COUNT`).
- `GET /admin/categories/create` & `POST /admin/categories/store`: Validasi nama minimal 3 karakter dan pembuatan slug unik via `makeUniqueSlug()`.
- `GET /admin/categories/edit/(:num)` & `POST /admin/categories/update/(:num)`: Pembaruan data dan slug kategori.
- `POST /admin/categories/delete/(:num)`: Memeriksa jumlah produk terkait sebelum menghapus; menolak hapus jika kategori masih digunakan.

**`ProductController.php`**
- `GET /admin/products` (`index`): Menghitung statistik ringkasan produk, menerapkan pencarian `?q=`, filter `?category=`, filter `?stock_filter=`, dan pagination (`bootstrap_full`).
- `GET /admin/products/create` & `POST /admin/products/store`: Validasi server-side (`id_category` wajib ada di tabel `categories`, `price >= 0`, `stock` bilangan bulat >= 0), validasi file upload, serta penyimpanan produk dan gambar secara atomik dalam transaksi database (`transBegin`/`transCommit`/`transRollback`).
- `GET /admin/products/edit/(:num)` & `POST /admin/products/update/(:num)`: Mengubah informasi produk, menampilkan galeri gambar tersimpan, dan menambah gambar baru.
- `POST /admin/products/stock/(:num)` (`updateStock`): Memperbarui kolom `stock` secara cepat dari tabel daftar produk.
- `POST /admin/products/(:num)/images/(:num)/primary` (`setPrimaryImage`): Mengatur satu gambar sebagai gambar utama (`is_primary = 1`).
- `POST /admin/products/(:num)/images/(:num)/delete` (`deleteImage`): Menghapus file fisik di `public/uploads/products/` dan record DB, serta otomatis mempromosikan gambar tersisa berikutnya menjadi utama bila gambar utama dihapus.
- `POST /admin/products/delete/(:num)` (`delete`): Menghapus seluruh file gambar fisik milik produk dan menghapus record produk.

### 2.4 Validasi Upload & Keamanan Direktori
- Validasi sisi server di `validateUploadedImages()` memeriksa MIME type (`image/jpeg`, `image/png`, `image/webp`), ekstensi file, ukuran maksimal 2 MB, dan batas maksimal 5 file per unggah.
- File disimpan menggunakan nama acak (`$file->getRandomName()`) di `public/uploads/products/`.
- File `public/uploads/.htaccess` menonaktifkan directory listing dan menolak eksekusi file skrip (`.php`, `.phar`, dll.).

### 2.5 Antarmuka (`app/Views/admin/`)
- `categories/{index,create,edit}.php` dan `products/{index,create,edit}.php` menggunakan layout `layouts/admin.php` (Bootstrap 5), dilengkapi pratinjau gambar JavaScript (`FileReader`), badge indikator stok rendah/habis, serta proteksi `csrf_field()` di seluruh form.

---

## 3. Verifikasi

Modul Product & Category Management terverifikasi melalui `tests/feature/ShopEaseFeatureTest.php`:
- Operasi tambah, edit, update stok (termasuk stok `0`), dan hapus produk berjalan konsisten di database.
- Input produk tanpa kategori valid dan penghapusan kategori yang masih memiliki produk berhasil ditolak.
- Gambar produk tersimpan di `public/uploads/products/` dengan flag `is_primary` dan proteksi `.htaccess` aktif; akses diizinkan untuk Admin & Operator serta ditolak untuk Customer.
