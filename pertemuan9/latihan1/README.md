# Latihan 1 — Tokobuah

**Nama (NRP):** Dwinanda Rakhish Baley (5025241198)  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Pertemuan 9  
**Framework:** CodeIgniter 4.7.7 (PHP 8.3 + MySQL 8.4)  


---

## 1. Deskripsi Proyek

Aplikasi **Tokobuah** merupakan gabungan utuh dari seluruh **7 sub-modul Latihan 1** pada satu direktori proyek CodeIgniter 4:

| Modul | Topik | Implementasi pada Proyek |
| :--- | :--- | :--- |
| **2.1** | Instalasi & Konfigurasi CI | Instalasi `codeigniter4/appstarter` v4.7.7, konfigurasi `.env` (`baseURL`, `database.default.*` ke `db_tokobuah`), serta Migration & Seeder |
| **2.2** | Fungsi Router & Controller | Routing halaman publik `/`, `/about`, `/contact` pada `app/Config/Routes.php` yang memanggil `Home::index()`, `Home::about()`, `Home::contact()`, `Home::sendContact()` |
| **2.3** | Bootstrap untuk View Aplikasi | Layout publik `app/Views/public/_layout.php` menggunakan Bootstrap 5.3 + Font Awesome 6 untuk Beranda (katalog buah), About, dan Contact |
| **2.4** | Template Bootstrap SBAdmin & Partials | Pemecahan template admin menjadi partial modular di `app/Views/admin/_partials/`: `head.php`, `navbar.php`, `sidebar.php`, `breadcrumb.php`, `footer.php`, `modal.php`, `js.php` |
| **2.5** | Mengenal Model dan CRUD | `ProductModel` + `Admin\Products` controller untuk operasi lengkap **Create, Read, Update, Delete** produk dengan validasi input |
| **2.6** | Penanganan File Upload | Upload foto produk (`multipart/form-data`) dengan validasi tipe gambar (`jpg/jpeg/png/webp`, maks 2 MB), penamaan acak (`getRandomName()`), penyimpanan di `public/upload/product/`, serta penghapusan otomatis foto lama saat update/delete |
| **2.7** | Mengatur Akses User | Autentikasi berbasis session (`Admin\Login`, `UserModel` dengan `password_hash`/`password_verify`, pencatatan `last_login`) dan proteksi seluruh route `/admin/*` melalui `App\Filters\AuthFilter` |

---

## 2. Struktur Direktori Utama

```text
latihan1/
├── .env                                    # Konfigurasi environment & database db_tokobuah
├── database/db_tokobuah.sql                # Dump SQL database siap import
└── app/
    ├── Config/
    │   ├── Filters.php                     # Registrasi alias filter 'auth'
    │   └── Routes.php                      # Definisi route publik, login, & grup admin
    ├── Controllers/
    │   ├── Home.php                        # index(), about(), contact(), sendContact()
    │   └── Admin/
    │       ├── Login.php                   # index(), authenticate(), logout()
    │       ├── Overview.php                # Dashboard statistik admin
    │       └── Products.php                # CRUD produk + upload & hapus file gambar
    ├── Database/
    │   ├── Migrations/
    │   │   ├── 2026-01-01-000001_CreateUsersTable.php
    │   │   └── 2026-01-01-000002_CreateProductsTable.php
    │   └── Seeds/TokobuahSeeder.php        # Seeder akun admin & 5 produk buah awal
    ├── Filters/AuthFilter.php              # Middleware proteksi halaman /admin/*
    ├── Models/
    │   ├── ProductModel.php
    │   └── UserModel.php
    └── Views/
        ├── public/ (_layout, home, about, contact)
        └── admin/
            ├── _partials/ (head, navbar, sidebar, breadcrumb, footer, modal, js)
            ├── login_page.php
            ├── overview.php
            └── product/ (list, new_form, edit_form)
```

---

## 3. Skema Database (`db_tokobuah`)

1. **`users`**: `user_id` (PK), `username` (UNIQUE), `password` (bcrypt), `email` (UNIQUE), `full_name`, `phone`, `role` (`admin`/`customer`), `last_login`, `photo`, `created_at`, `is_active`.
2. **`products`**: `product_id` (PK, VARCHAR), `name`, `price`, `image` (default `default.svg`), `description`, `created_at`, `updated_at`.

---

## 4. Daftar Route Utama

| Method | URI | Controller::Method | Akses |
| :--- | :--- | :--- | :--- |
| GET | `/` | `Home::index` | Publik |
| GET | `/about` | `Home::about` | Publik |
| GET / POST | `/contact` | `Home::contact` / `Home::sendContact` | Publik |
| GET / POST | `/admin/login` | `Admin\Login::index` / `authenticate` | Publik |
| GET | `/admin/logout` | `Admin\Login::logout` | Terautentikasi |
| GET | `/admin` | `Admin\Overview::index` | Filter `auth` |
| GET | `/admin/products` | `Admin\Products::index` | Filter `auth` |
| GET / POST | `/admin/products/add` / `store` | `Admin\Products::add` / `store` | Filter `auth` |
| GET / POST | `/admin/products/edit/(:segment)` / `update/(:segment)` | `Admin\Products::edit` / `update` | Filter `auth` |
| GET | `/admin/products/delete/(:segment)` | `Admin\Products::delete` | Filter `auth` |

---

## 5. Cara Menjalankan

1. Pastikan MySQL aktif dan database `db_tokobuah` sudah dibuat (atau import `database/db_tokobuah.sql`).
2. Jalankan migrasi & seeder:
   ```powershell
   php spark migrate
   php spark db:seed TokobuahSeeder
   ```
3. Jalankan server lokal:
   ```powershell
   php spark serve --port 8081
   ```
4. Akses di browser: `http://localhost:8081`
   - **Akun Admin Demo:** Username `admin` | Password `admin123`

---

## 6. Hasil Pengujian

Seluruh pengujian HTTP dan autentikasi telah diverifikasi berjalan lancar:
- Halaman publik `/`, `/about`, `/contact`, `/admin/login` mengembalikan `200 OK`.
- Akses `/admin` tanpa login otomatis di-redirect ke `/admin/login` oleh `AuthFilter`.
- Login dengan akun `admin` / `admin123` berhasil masuk ke `/admin` serta membuka `/admin/products` dan `/admin/products/add` (`200 OK`).
