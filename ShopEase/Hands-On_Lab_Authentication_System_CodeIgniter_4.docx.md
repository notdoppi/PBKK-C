**HANDS-ON LAB**

# **Authentication System** **menggunakan CodeIgniter 4**

Implementasi Registrasi, Login, Session, Role, dan Logout  
Aplikasi Toko Online ShopEase

| FRAMEWORKCodeIgniter 4 | DATABASEMySQL / db\_shopease | UI FRAMEWORKBootstrap 5 |
| :---: | :---: | :---: |

# **Deskripsi Praktikum**

Pada praktikum ini, mahasiswa membangun modul Authentication untuk aplikasi ShopEase menggunakan CodeIgniter 4 dan MySQL. Modul mencakup pembuatan akun customer, validasi registrasi, penyimpanan password dalam bentuk hash, proses login, pengelolaan session, pembatasan akses berdasarkan role, serta logout.

# **Tujuan Pembelajaran**

* Membuat database dan tabel users untuk menyimpan data pengguna.  
* Menghubungkan aplikasi CodeIgniter 4 dengan database MySQL.  
* Mengimplementasikan Model, Controller, View, dan Routes untuk authentication.  
* Menerapkan validasi input dan password hashing.  
* Mengelola session pengguna dan redirect berdasarkan role.  
* Melindungi halaman menggunakan AuthFilter.

# **Arsitektur dan Alur Proses**

## **Alur Registrasi**

1. User mengisi formulir registrasi.  
2. AuthController memvalidasi data yang dikirim.  
3. Password di-hash menggunakan password\_hash().  
4. UserModel menyimpan data ke tabel users.  
5. Aplikasi menampilkan pesan berhasil dan mengarahkan user ke halaman login.

## **Alur Login**

6. User memasukkan email dan password.  
7. AuthController mencari data pengguna melalui UserModel.  
8. password\_verify() memeriksa kecocokan password.  
9. Aplikasi meregenerasi session ID dan menyimpan identitas serta role pengguna.  
10. Pengguna diarahkan sesuai role: customer, admin, atau operator.

# **1\. Membuat Database MySQL**

Buat database db\_shopease melalui phpMyAdmin atau MySQL client.

CREATE DATABASE db\_shopease;

USE db\_shopease;

Buat tabel users dengan struktur berikut:

CREATE TABLE users (

    id\_user INT AUTO\_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM('customer', 'admin', 'operator')

        NOT NULL DEFAULT 'customer',

    phone VARCHAR(20),

    address TEXT,

    created\_at DATETIME NULL,

    updated\_at DATETIME NULL

);

| Field | Tipe Data | Keterangan |
| :---- | :---- | :---- |
| id\_user | INT | Primary Key, auto increment |
| name | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(100) | Email unik |
| password | VARCHAR(255) | Password hash |
| role | ENUM | customer, admin, operator |
| phone | VARCHAR(20) | Nomor telepon |
| address | TEXT | Alamat pengguna |
| created\_at | DATETIME | Waktu registrasi |
| updated\_at | DATETIME | Waktu perubahan |

Catatan: role default adalah customer. Formulir registrasi publik tidak menyediakan pilihan role admin atau operator. Akun dengan hak istimewa harus dibuat atau ditetapkan melalui proses administrasi yang aman.

# **2\. Konfigurasi Koneksi Database**

Buka file .env pada direktori utama proyek. Aktifkan dan sesuaikan konfigurasi berikut:

CI\_ENVIRONMENT \= development

 

database.default.hostname \= localhost

database.default.database \= db\_shopease

database.default.username \= root

database.default.password \=

database.default.DBDriver \= MySQLi

database.default.port \= 3306

Sesuaikan hostname, username, password, dan port dengan konfigurasi MySQL lokal yang digunakan.

# **3\. Membuat UserModel**

Buat file app/Models/UserModel.php.

\<?php

 

namespace App\\Models;

 

use CodeIgniter\\Model;

 

class UserModel extends Model

{

    protected \$table            \= 'users';

    protected \$primaryKey       \= 'id\_user';

    protected \$useAutoIncrement \= true;

    protected \$returnType       \= 'array';

 

    protected \$allowedFields \= \[

        'name',

        'email',

        'password',

        'role',

        'phone',

        'address'

    \];

 

    protected \$useTimestamps \= true;

    protected \$dateFormat    \= 'datetime';

    protected \$createdField  \= 'created\_at';

    protected \$updatedField  \= 'updated\_at';

}

UserModel mengatur akses ke tabel users, termasuk penyimpanan data registrasi, pencarian pengguna berdasarkan email, dan pengelolaan timestamp.

# **4\. Membuat AuthController**

Buat file app/Controllers/AuthController.php.

\<?php

 

namespace App\\Controllers;

 

use App\\Models\\UserModel;

 

class AuthController extends BaseController

{

    protected \$userModel;

 

    public function \_\_construct()

    {

        \$this-\>userModel \= new UserModel();

    }

 

    // Menampilkan halaman registrasi

    public function register()

    {

        return view('auth/register');

    }

 

    // Menyimpan akun baru

    public function store()

    {

        \$rules \= \[

            'name' \=\> \[

                'rules' \=\> 'required\|min\_length\[3\]\|max\_length\[100\]',

                'errors' \=\> \[

                    'required' \=\> 'Nama wajib diisi.',

                    'min\_length' \=\> 'Nama minimal 3 karakter.'

                \]

            \],

            'email' \=\> \[

                'rules' \=\> 'required\|valid\_email\|is\_unique\[users.email\]',

                'errors' \=\> \[

                    'required' \=\> 'Email wajib diisi.',

                    'valid\_email' \=\> 'Format email tidak valid.',

                    'is\_unique' \=\> 'Email sudah terdaftar.'

                \]

            \],

            'password' \=\> \[

                'rules' \=\> 'required\|min\_length\[8\]',

                'errors' \=\> \[

                    'required' \=\> 'Password wajib diisi.',

                    'min\_length' \=\> 'Password minimal 8 karakter.'

                \]

            \],

            'password\_confirm' \=\> \[

                'rules' \=\> 'required\|matches\[password\]',

                'errors' \=\> \[

                    'required' \=\> 'Konfirmasi password wajib diisi.',

                    'matches' \=\> 'Konfirmasi password tidak sama.'

                \]

            \]

        \];

 

        if (\!\$this-\>validate(\$rules)) {

            return view('auth/register', \[

                'validation' \=\> \$this-\>validator

            \]);

        }

 

        \$this-\>userModel-\>insert(\[

            'name' \=\> trim(\$this-\>request-\>getPost('name')),

            'email' \=\> strtolower(trim(\$this-\>request-\>getPost('email'))),

            'password' \=\> password\_hash(

                \$this-\>request-\>getPost('password'),

                PASSWORD\_DEFAULT

            ),

            'role' \=\> 'customer',

            'phone' \=\> \$this-\>request-\>getPost('phone'),

            'address' \=\> \$this-\>request-\>getPost('address')

        \]);

 

        return redirect()-\>to('/login')

            \-\>with('success', 'Registrasi berhasil. Silakan login.');

    }

 

    // Menampilkan halaman login

    public function login()

    {

        return view('auth/login');

    }

 

    // Memproses login

    public function authenticate()

    {

        \$rules \= \[

            'email' \=\> 'required\|valid\_email',

            'password' \=\> 'required'

        \];

 

        if (\!\$this-\>validate(\$rules)) {

            return view('auth/login', \[

                'validation' \=\> \$this-\>validator

            \]);

        }

 

        \$email \= strtolower(trim(\$this-\>request-\>getPost('email')));

        \$password \= \$this-\>request-\>getPost('password');

 

        \$user \= \$this-\>userModel

            \-\>where('email', \$email)

            \-\>first();

 

        if (

            \!\$user \|\|

            \!password\_verify(\$password, \$user\['password'\])

        ) {

            return redirect()-\>back()

                \-\>withInput()

                \-\>with('error', 'Email atau password salah.');

        }

 

        // Regenerasi session ID setelah autentikasi berhasil

        session()-\>regenerate(true);

 

        session()-\>set(\[

            'isLoggedIn' \=\> true,

            'user\_id'    \=\> \$user\['id\_user'\],

            'name'       \=\> \$user\['name'\],

            'email'      \=\> \$user\['email'\],

            'role'       \=\> \$user\['role'\]

        \]);

 

        // Redirect sesuai role

        switch (\$user\['role'\]) {

            case 'admin':

                return redirect()-\>to('/admin');

            case 'operator':

                return redirect()-\>to('/operator');

            default:

                return redirect()-\>to('/');

        }

    }

 

    // Mengakhiri session

    public function logout()

    {

        session()-\>destroy();

 

        return redirect()-\>to('/login')

            \-\>with('success', 'Anda berhasil logout.');

    }

}

# **5\. Membuat Routes.php**

Buka app/Config/Routes.php dan tambahkan route authentication berikut. Pertahankan konfigurasi routing lain yang sudah ada.

// Homepage

\$routes-\>get('/', 'HomeController::index');

 

// Authentication

\$routes-\>get('register', 'AuthController::register');

\$routes-\>post('register', 'AuthController::store');

 

\$routes-\>get('login', 'AuthController::login');

\$routes-\>post('login', 'AuthController::authenticate');

 

\$routes-\>post('logout', 'AuthController::logout');

# **6\. Membuat Halaman Registrasi**

Buat folder app/Views/auth/ jika belum tersedia, kemudian buat file register.php.

\<\!DOCTYPE html\>

\<html lang="id"\>

\<head\>

    \<meta charset="UTF-8"\>

    \<meta name="viewport" content="width=device-width, initial-scale=1"\>

    \<title\>Registrasi \- ShopEase\</title\>

    \<link href="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

          rel="stylesheet"\>

\</head\>

\<body class="bg-light"\>

\<div class="container py-5"\>

    \<div class="row justify-content-center"\>

        \<div class="col-md-6 col-lg-5"\>

            \<div class="card shadow border-0"\>

                \<div class="card-header bg-primary text-white text-center p-4"\>

                    \<h3\>ShopEase\</h3\>

                    \<p class="mb-0"\>Registrasi Akun Baru\</p\>

                \</div\>

                \<div class="card-body p-4"\>

 

                    \<?php if (isset(\$validation)): ?\>

                        \<div class="alert alert-danger"\>

                            \<?= \$validation-\>listErrors() ?\>

                        \</div\>

                    \<?php endif; ?\>

 

                    \<form action="\<?= site\_url('register') ?\>" method="POST"\>

                        \<?= csrf\_field() ?\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Nama Lengkap\</label\>

                            \<input type="text" name="name" class="form-control"

                                   value="\<?= old('name') ?\>"

                                   placeholder="Masukkan nama lengkap" required\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Email\</label\>

                            \<input type="email" name="email" class="form-control"

                                   value="\<?= old('email') ?\>"

                                   placeholder="nama@email.com" required\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Nomor Telepon\</label\>

                            \<input type="text" name="phone" class="form-control"

                                   value="\<?= old('phone') ?\>"

                                   placeholder="08xxxxxxxxxx"\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Alamat\</label\>

                            \<textarea name="address" class="form-control"

                                      rows="2"\>\<?= old('address') ?\>\</textarea\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Password\</label\>

                            \<input type="password" name="password" class="form-control"

                                   placeholder="Minimal 8 karakter" required\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Konfirmasi Password\</label\>

                            \<input type="password" name="password\_confirm"

                                   class="form-control"

                                   placeholder="Ulangi password" required\>

                        \</div\>

 

                        \<button type="submit" class="btn btn-primary w-100"\>

                            Daftar Sekarang

                        \</button\>

                    \</form\>

 

                    \<hr\>

                    \<p class="text-center mb-0"\>

                        Sudah memiliki akun?

                        \<a href="\<?= site\_url('login') ?\>"\>Login di sini\</a\>

                    \</p\>

                \</div\>

            \</div\>

        \</div\>

    \</div\>

\</div\>

\</body\>

\</html\>

# **7\. Membuat Halaman Login**

Buat file app/Views/auth/login.php.

\<\!DOCTYPE html\>

\<html lang="id"\>

\<head\>

    \<meta charset="UTF-8"\>

    \<meta name="viewport" content="width=device-width, initial-scale=1"\>

    \<title\>Login \- ShopEase\</title\>

    \<link href="https\://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

          rel="stylesheet"\>

\</head\>

\<body class="bg-light"\>

\<div class="container py-5"\>

    \<div class="row justify-content-center"\>

        \<div class="col-md-5"\>

            \<div class="card shadow border-0"\>

                \<div class="card-header bg-primary text-white text-center p-4"\>

                    \<h3\>ShopEase\</h3\>

                    \<p class="mb-0"\>Login Pengguna\</p\>

                \</div\>

                \<div class="card-body p-4"\>

 

                    \<?php if (session()-\>getFlashdata('success')): ?\>

                        \<div class="alert alert-success"\>

                            \<?= esc(session()-\>getFlashdata('success')) ?\>

                        \</div\>

                    \<?php endif; ?\>

 

                    \<?php if (session()-\>getFlashdata('error')): ?\>

                        \<div class="alert alert-danger"\>

                            \<?= esc(session()-\>getFlashdata('error')) ?\>

                        \</div\>

                    \<?php endif; ?\>

 

                    \<?php if (isset(\$validation)): ?\>

                        \<div class="alert alert-danger"\>

                            \<?= \$validation-\>listErrors() ?\>

                        \</div\>

                    \<?php endif; ?\>

 

                    \<form action="\<?= site\_url('login') ?\>" method="POST"\>

                        \<?= csrf\_field() ?\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Email\</label\>

                            \<input type="email" name="email" class="form-control"

                                   value="\<?= old('email') ?\>"

                                   placeholder="Masukkan email" required\>

                        \</div\>

 

                        \<div class="mb-3"\>

                            \<label class="form-label"\>Password\</label\>

                            \<input type="password" name="password"

                                   class="form-control"

                                   placeholder="Masukkan password" required\>

                        \</div\>

 

                        \<button type="submit" class="btn btn-primary w-100"\>

                            Login

                        \</button\>

                    \</form\>

 

                    \<hr\>

                    \<p class="text-center mb-0"\>

                        Belum memiliki akun?

                        \<a href="\<?= site\_url('register') ?\>"\>Registrasi\</a\>

                    \</p\>

                \</div\>

            \</div\>

        \</div\>

    \</div\>

\</div\>

\</body\>

\</html\>

# **8\. Mengaktifkan URL dan Form Helper**

Buka app/Controllers/BaseController.php dan pastikan helper berikut tersedia:

protected \$helpers \= \['url', 'form'\];

# **9\. Membuat AuthFilter**

Buat file app/Filters/AuthFilter.php untuk membatasi halaman berdasarkan status login dan role.

\<?php

 

namespace App\\Filters;

 

use CodeIgniter\\Filters\\FilterInterface;

use CodeIgniter\\HTTP\\RequestInterface;

use CodeIgniter\\HTTP\\ResponseInterface;

 

class AuthFilter implements FilterInterface

{

    public function before(

        RequestInterface \$request,

        \$arguments \= null

    ) {

        \$session \= session();

 

        if (\!\$session-\>get('isLoggedIn')) {

            \$session-\>setFlashdata(

                'error',

                'Silakan login terlebih dahulu.'

            );

 

            return redirect()-\>to('/login');

        }

 

        if (

            \!empty(\$arguments) &&

            \!in\_array(\$session-\>get('role'), \$arguments, true)

        ) {

            return redirect()-\>to('/');

        }

    }

 

    public function after(

        RequestInterface \$request,

        ResponseInterface \$response,

        \$arguments \= null

    ) {

        // Tidak ada proses tambahan

    }

}

Daftarkan alias filter pada app/Config/Filters.php di bagian \$aliases:

'auth' \=\> \\App\\Filters\\AuthFilter::class,

Contoh penggunaan pada Routes.php:

\$routes-\>group('admin', \[

    'filter' \=\> 'auth:admin'

\], static function (\$routes) {

    \$routes-\>get('/', 'Admin\\DashboardController::index');

});

 

\$routes-\>group('operator', \[

    'filter' \=\> 'auth:operator'

\], static function (\$routes) {

    \$routes-\>get('/', 'Operator\\DashboardController::index');

});

# **10\. Struktur Folder Hasil Implementasi**

shopease/

├── app/

│   ├── Config/

│   │   ├── Database.php

│   │   ├── Filters.php

│   │   └── Routes.php

│   ├── Controllers/

│   │   ├── BaseController.php

│   │   └── AuthController.php

│   ├── Models/

│   │   └── UserModel.php

│   ├── Filters/

│   │   └── AuthFilter.php

│   └── Views/

│       └── auth/

│           ├── login.php

│           └── register.php

├── public/

├── writable/

├── .env

└── spark

# **11\. Menjalankan dan Menguji Aplikasi**

Jalankan server dari direktori utama proyek:

php spark serve

Buka URL berikut pada browser:

| Fungsi | Method | URL |
| :---- | :---- | :---- |
| Halaman registrasi | GET | http\://localhost:8080/register |
| Halaman login | GET | http\://localhost:8080/login |
| Proses registrasi | POST | /register |
| Proses login | POST | /login |
| Proses logout | POST | /logout |

# **12\. Skenario Pengujian**

| No. | Skenario | Hasil yang Diharapkan |
| :---- | :---- | :---- |
| 1 | Registrasi user baru | Berhasil |
| 2 | Registrasi email yang sama | Ditolak |
| 3 | Password kurang dari 8 karakter | Ditolak |
| 4 | Konfirmasi password berbeda | Ditolak |
| 5 | Login dengan data benar | Berhasil |
| 6 | Login dengan password salah | Ditolak |
| 7 | Logout | Session berakhir |
| 8 | Akses halaman terlindungi tanpa login | Redirect ke Login |

# **13\. Membuat Akun Administrator dan Operator untuk Pengujian**

Buat akun melalui halaman registrasi terlebih dahulu, kemudian ubah role melalui phpMyAdmin atau SQL client. Jangan menyediakan pilihan role admin/operator pada formulir registrasi publik.

\-- Menetapkan akun sebagai administrator

UPDATE users

SET role \= 'admin'

WHERE email \= 'admin@shopease.com';

 

\-- Menetapkan akun sebagai operator

UPDATE users

SET role \= 'operator'

WHERE email \= 'operator@shopease.com';

# **14\. Checklist Keberhasilan Praktikum**

☐  Database db\_shopease berhasil dibuat.

☐  Tabel users berhasil dibuat.

☐  Koneksi database CI4 berhasil.

☐  UserModel berhasil dibuat.

☐  AuthController berhasil dibuat.

☐  Routes.php berhasil dikonfigurasi.

☐  Halaman registrasi berhasil ditampilkan.

☐  Halaman login berhasil ditampilkan.

☐  Registrasi menyimpan password dalam bentuk hash.

☐  Login berhasil membuat session.

☐  AuthFilter berhasil membatasi akses.

☐  Logout berhasil mengakhiri session.

# **15\. Tahapan Pengembangan ShopEase Selanjutnya**

| Tahap | Modul | Cakupan |
| :---- | :---- | :---- |
| 1 | Authentication | Registrasi, Login, Logout, Session, dan Role |
| 2 | Dashboard Customer | Profil pengguna dan ringkasan aktivitas |
| 3 | Product Management | CRUD kategori dan produk |
| 4 | Shopping Cart | Menambahkan dan mengelola keranjang |
| 5 | Checkout & Payment | Pembuatan pesanan dan pembayaran |
| 6 | Order Management | Pengelolaan pesanan oleh Admin dan Operator |

# **Catatan Keamanan dan Implementasi**

* Gunakan HTTPS pada aplikasi yang dipublikasikan.  
* Aktifkan dan konfigurasi CSRF protection pada formulir.  
* Tambahkan pembatasan percobaan login (rate limiting).  
* Jangan pernah menyimpan password dalam bentuk teks biasa.  
* Pastikan akun admin dan operator hanya diberikan melalui proses administrasi yang aman.  
* Pastikan konfigurasi session dan cookie sesuai lingkungan deployment.

# **Penutup**

Setelah menyelesaikan praktikum ini, mahasiswa diharapkan memahami hubungan Database → Model → Controller → View → Routing → Filter dalam implementasi authentication menggunakan CodeIgniter 4\. Modul ini menjadi fondasi untuk pengembangan dashboard, katalog produk, keranjang belanja, checkout, pembayaran, dan manajemen pesanan pada aplikasi ShopEase.