# Laporan Implementasi: Sistem Autentikasi & Otorisasi ShopEase

Dokumen ini menjelaskan fitur dan implementasi modul autentikasi, manajemen session, serta pembatasan hak akses berbasis role (RBAC) pada aplikasi **ShopEase**.

---

## 1. Fitur yang Diimplementasikan

- **Registrasi Akun Customer:** Pengguna baru dapat mendaftar dengan nama lengkap, email unik, nomor telepon, alamat, dan password minimal 8 karakter beserta konfirmasinya. Role akun baru dikunci sebagai `customer` di sisi server.
- **Login & Redirect Berbasis Role:** Pengguna masuk menggunakan email dan password. Setelah terautentikasi, sistem secara otomatis mengarahkan **Administrator** ke `/admin`, **Operator** ke `/operator`, dan **Customer** ke halaman utama `/`.
- **Logout Aman:** Mengakhiri sesi pengguna melalui permintaan `POST /logout` dengan penghapusan seluruh data session dan proteksi CSRF.
- **Proteksi Akses Berbasis Role (RBAC):** Membatasi akses halaman privat sesuai status login dan role pengguna (`customer`, `operator`, `admin`).
- **Pengamanan Autentikasi:** Hashing password (`password_hash`/`password_verify`), regenerasi ID session saat login, pesan gagal login generik, pembatasan percobaan login (rate limiting), serta proteksi CSRF global.

---

## 2. Implementasi pada Aplikasi ShopEase

### 2.1 Database (`users`)
Didefinisikan pada `app/Database/Migrations/2026-11-04-000001_CreateShopEaseSchema.php` dengan kolom:
- `id_user` (Primary Key, auto increment)
- `name`, `email` (Unique), `password` (hash 255 karakter), `role` (`ENUM('customer','admin','operator')`, default `'customer'`)
- `phone`, `address`, `is_active` (flag status aktif akun), `created_at`, `updated_at`

### 2.2 Model (`app/Models/UserModel.php`)
Mengelola operasi baca/tulis pada tabel `users` dengan `$primaryKey = 'id_user'`, `$useTimestamps = true`, dan `$allowedFields = ['name', 'email', 'password', 'role', 'phone', 'address', 'is_active']`.

### 2.3 Controller (`app/Controllers/AuthController.php`)
| Endpoint | Method | Implementasi |
| :--- | :--- | :--- |
| `GET /register` | `register()` | Menampilkan form registrasi (`auth/register`) atau mengarahkan pengguna yang sudah login sesuai rolenya. |
| `POST /register` | `store()` | Memvalidasi input (`name`, `email` unik, `password` min. 8 karakter, `password_confirm`), melakukan hashing dengan `PASSWORD_DEFAULT`, menyimpan user baru dengan role tetap `'customer'`, lalu mengarahkan ke `/login`. |
| `GET /login` | `login()` | Menampilkan form login (`auth/login`). |
| `POST /login` | `authenticate()` | Menerapkan `service('throttler')` (maks. 10 percobaan/menit per IP), memverifikasi kredensial dengan `password_verify()`, memeriksa `is_active`, menjalankan `session()->regenerate(true)`, menyimpan data session (`isLoggedIn`, `user_id`, `name`, `email`, `role`), dan mengarahkan sesuai role. |
| `POST /logout` | `logout()` | Menghapus seluruh atribut session via `session()->remove(...)` dan `session()->destroy()`, lalu redirect ke `/login`. |

### 2.4 Filter & Routing (`AuthFilter.php`, `Filters.php`, `Routes.php`)
- **`app/Filters/AuthFilter.php`:** Memeriksa `session()->get('isLoggedIn')` (jika belum login -> redirect `/login`) dan mencocokkan `session()->get('role')` terhadap argumen role pada route (jika tidak sesuai -> redirect `/`).
- **`app/Config/Filters.php`:** Mendaftarkan alias `'auth' => \App\Filters\AuthFilter::class`, serta mengaktifkan filter global `'csrf'` (before) dan `'secureheaders'` (after).
- **Pembagian Grup Route di `app/Config/Routes.php`:**
  - `auth:customer` — profil/alamat (`/account`), keranjang (`/cart`), checkout (`/checkout`), dan pesanan customer (`/orders`).
  - `auth:operator` — dashboard operator (`/operator`).
  - `auth:admin,operator` — manajemen produk, kategori, dan pengiriman pesanan (`/admin/products`, `/admin/categories`, `/admin/orders`).
  - `auth:admin` — dashboard admin (`/admin`), verifikasi pembayaran (`/admin/payments`), laporan penjualan (`/admin/reports`), dan manajemen pengguna (`/admin/users`).

### 2.5 Antarmuka (`app/Views/auth/`)
- `register.php` dan `login.php` menggunakan layout `layouts/frontend.php` berbasis Bootstrap 5, dilengkapi `<?= csrf_field() ?>`, fungsi `old()` untuk mempertahankan isian saat validasi gagal, serta tampilan pesan flash `success`/`error` dan daftar error validasi.

---

## 3. Verifikasi

Fungsionalitas autentikasi dan otorisasi terverifikasi melalui pengujian otomatis di `tests/feature/ShopEaseFeatureTest.php`:
- Registrasi akun baru tersimpan dengan password ter-hash dan role terkunci `customer`; email duplikat, password pendek, dan konfirmasi tidak cocok ditolak.
- Login mengarahkan masing-masing role ke dashboard yang tepat, password salah ditolak dengan pesan generik, dan logout mengosongkan session.
- Akses tanpa login dialihkan ke `/login`, akses lintas role ditolak oleh `AuthFilter`, dan request `POST` tanpa token CSRF ditolak oleh framework.
