# Latihan 2.1 — Sistem Informasi Akademik (SIAKAD)

**Nama (NRP):** Dwinanda Rakhish Baley (5025241198)  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) — Pertemuan 9  
**Framework:** CodeIgniter 4.7.7 (PHP 8.3 + MySQL 8.4)  


---

## 1. Deskripsi Proyek

Aplikasi **Sistem Informasi Akademik (SIAKAD)** berbasis web menggunakan arsitektur MVC CodeIgniter 4 untuk mengelola seluruh siklus data akademik perguruan tinggi, mulai dari master data fakultas/jurusan hingga pencetakan KHS (IPS) dan Transkrip Nilai (IPK).

### Fitur Utama
1. **Autentikasi & Proteksi Akses (`Auth` + `AuthFilter`)**: Login/logout berbasis session dan proteksi seluruh halaman dashboard akademik.
2. **Dashboard Akademik**: Ringkasan jumlah Mahasiswa, Dosen, Mata Kuliah, Prodi/Jurusan, status Tahun Akademik aktif, serta tautan cepat ke KRS, KHS, dan Transkrip tiap mahasiswa.
3. **Master Data Akademik (CRUD)**:
   - **Jurusan / Fakultas** (`jurusan`)
   - **Program Studi** (`prodi` berelasi dengan `jurusan`)
   - **Mata Kuliah** (`matakuliah` berelasi dengan `prodi`, menyimpan SKS & semester)
   - **Dosen** (`dosen` dengan NIDN & relasi `prodi`)
   - **Mahasiswa** (`mahasiswa` dengan NIM/NRP, biodata lengkap, & relasi `prodi`)
4. **Tahun Akademik (`tahun_akademik`)**: Tambah periode semester Ganjil/Genap dan fitur **Aktifkan** satu tahun akademik aktif.
5. **KRS (Kartu Rencana Studi)**: Tambah & hapus mata kuliah yang diambil mahasiswa per tahun akademik dengan pencegahan duplikasi mata kuliah dan kalkulasi total SKS.
6. **Input Nilai**: Input massal nilai huruf (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`) untuk seluruh mata kuliah KRS mahasiswa.
7. **KHS & Transkrip Nilai**: Perhitungan otomatis bobot nilai (`A=4.0`, `AB=3.5`, `B=3.0`, `BC=2.5`, `C=2.0`, `D=1.0`, `E=0.0`), mutu (`SKS × Bobot`), **IPS** (Indeks Prestasi Semester), dan **IPK** kumulatif.

---

## 2. Skema Database (`db_siakad`)

Terdiri dari **8 tabel relasional** dengan foreign key:
- `users` (`id`, `username`, `email`, `password`, `full_name`, `level`, `is_active`)
- `jurusan` (`id_jurusan`, `kode_jurusan`, `nama_jurusan`)
- `prodi` (`id_prodi`, `kode_prodi`, `nama_prodi`, `id_jurusan` FK)
- `tahun_akademik` (`id_thn_akad`, `tahun_akademik`, `semester`, `status`)
- `matakuliah` (`id_matakuliah`, `kode_matakuliah`, `nama_matakuliah`, `sks`, `semester`, `id_prodi` FK)
- `dosen` (`id_dosen`, `nidn`, `nama_dosen`, `alamat`, `jenis_kelamin`, `email`, `telp`, `id_prodi` FK)
- `mahasiswa` (`id_mahasiswa`, `nim`, `nama_lengkap`, `alamat`, `email`, `telepon`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `id_prodi` FK)
- `krs` (`id_krs`, `id_thn_akad` FK, `nim`, `id_matakuliah` FK, `nilai`)

Dump database tersedia di `database/db_siakad.sql`.

---

## 3. Daftar Route Utama

| Route | Controller | Fungsi |
| :--- | :--- | :--- |
| `/login`, `/logout` | `Auth` | Login dan Logout pengguna |
| `/`, `/dashboard` | `Dashboard` | Ringkasan statistik & daftar mahasiswa |
| `/jurusan`, `/prodi`, `/matakuliah` | `Jurusan`, `Prodi`, `Matakuliah` | CRUD Master Struktur Akademik |
| `/dosen`, `/mahasiswa` | `Dosen`, `Mahasiswa` | CRUD Data Civitas Akademika |
| `/tahun-akademik` | `TahunAkademik` | Kelola & aktifkan semester aktif |
| `/krs`, `/nilai`, `/khs`, `/transkrip` | `Krs`, `Nilai`, `Khs` | Pengisian KRS, Input Nilai, KHS (IPS), Transkrip (IPK) |

---

## 4. Cara Menjalankan

1. Pastikan MySQL aktif dan database `db_siakad` sudah tersedia (atau import `database/db_siakad.sql`).
2. Jalankan migrasi & seeder:
   ```powershell
   php spark migrate
   php spark db:seed SiakadSeeder
   ```
3. Jalankan server lokal:
   ```powershell
   php spark serve --port 8082
   ```
4. Buka `http://localhost:8082/login`
   - **Akun Demo:** Username `admin` | Password `admin123`

---

## 5. Hasil Pengujian

Seluruh endpoint utama telah diuji secara langsung:
- Akses `/dashboard` tanpa sesi login otomatis diarahkan ke `/login`.
- Login dengan `admin` / `admin123` berhasil masuk ke `/dashboard`.
- Seluruh modul (`/jurusan`, `/prodi`, `/matakuliah`, `/dosen`, `/mahasiswa`, `/tahun-akademik`, `/krs`, `/nilai`, `/khs`, `/transkrip`) merespons `200 OK` dengan data awal dan perhitungan IPS/IPK yang akurat.
