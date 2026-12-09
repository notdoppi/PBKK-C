# TIKETIN — Online Ticket Booking & Management System

Aplikasi pemesanan dan pengelolaan tiket acara berbasis web dengan arsitektur **Client-Server**, dibangun menggunakan **CodeIgniter 4**, **PHP 8.3**, **MySQL / MariaDB**, dan **Bootstrap 5** sesuai spesifikasi Product Requirements Document (PRD) TIKETIN v1.0.

## Fitur Utama

### 1. Customer Portal & Landing Page
- **Landing Page** simple, modern, dan responsif dengan pencarian acara cepat, filter kategori, Event Populer, Event Terbaru, dan alur 3 langkah pemesanan.
- **Katalog & Detail Acara**: pencarian, filter kategori, pengurutan, sisa kuota real-time, serta kalkulasi harga otomatis (`Subtotal + Biaya Admin - Diskon`).
- **Booking & Checkout**: reservasi stok atomik (`SELECT ... FOR UPDATE`), countdown batas pembayaran (15 menit), auto-release stok jika kedaluwarsa/batal.
- **Pembayaran & Webhook Gateway**: QRIS, Virtual Account, E-Wallet, Transfer Bank, Konfirmasi Manual, plus simulator Payment Gateway yang memicu verifikasi HMAC-SHA256 pada `POST /webhooks/payment` secara idempoten.
- **E-Ticket & QR Code**: penerbitan otomatis setelah pembayaran terverifikasi (`Paid`), dilengkapi QR Code unik terenkripsi dan unduh **E-Ticket PDF** (Dompdf).
- **Profil & Riwayat**: ubah profil, ganti kata sandi, lupa/reset kata sandi, serta riwayat transaksi & aktivitas.

### 2. Management Portal (RBAC: Super Admin, Event Organizer, Ticket Officer)
- **Dashboard Analitik**: KPI penjualan, tiket terjual, pendapatan, rekap check-in, grafik Chart.js 7 hari terakhir, grafik omzet per kategori, transaksi terbaru, dan acara populer (Event Organizer otomatis ter-scope pada acara miliknya).
- **Kelola Acara & Kategori Acara**: CRUD acara, unggah poster dengan validasi MIME & nama file acak, publikasi/arsip (soft delete), penugasan Ticket Officer.
- **Kelola Kategori Tiket**: harga, kuota, reserved, terjual, sisa tersedia, batas maksimal per transaksi, dan periode penjualan.
- **Kelola Transaksi & Pembayaran**: pantau status booking, lepas booking kedaluwarsa, verifikasi manual, proses refund (otomatis batalkan e-ticket & kembalikan stok), serta audit log webhook (`payment_logs`).
- **Kelola Peserta & E-Ticket**: daftar seluruh peserta/e-ticket per acara beserta status check-in.
- **Validasi QR Check-in**: pemindai kamera QR real-time (`html5-qrcode`) + input manual kode tiket/token, validasi atomik anti-scan ganda, dan riwayat check-in.
- **Laporan Terintegrasi (PDF & Excel)**: mendukung 7 jenis laporan PRD (`FR-061` s/d `FR-067`) dengan filter periode & acara, ekspor **PDF (Dompdf)** dan **Excel `.xlsx` (PhpSpreadsheet)**.
- **Kelola Pengguna & Pengaturan**: CRUD pengguna & role, aktif/nonaktifkan akun, konfigurasi biaya admin & durasi booking, serta audit log aktivitas (`activity_logs`).

## Akun Demo (Password: `password123`)

| Role | Email | Hak Akses |
|------|-------|-----------|
| **Super Admin** | `admin@tiketin.id` | Akses penuh semua modul, pengguna, konfigurasi, dan laporan |
| **Event Organizer** | `organizer@tiketin.id` | Kelola acara, kategori tiket, transaksi, peserta, QR check-in, dan laporan acara miliknya |
| **Ticket Officer** | `officer@tiketin.id` | Scanner QR Code & validasi check-in pada acara yang ditugaskan |
| **Customer** | `customer@tiketin.id` | Cari acara, pesan tiket, bayar, unduh e-ticket PDF, dan lihat riwayat |

## Cara Menjalankan Aplikasi

1. Pastikan **PHP 8.2+**, **Composer**, dan **MySQL / MariaDB** sudah aktif.
2. Buat database `tiketin` (atau impor langsung file [`database/tiketin.sql`](database/tiketin.sql)).
3. Sesuaikan konfigurasi database di file `.env`.
4. Jalankan migrasi & seeder:
   ```bash
   php spark migrate --all
   php spark db:seed TiketinSeeder
   ```
5. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve --port=8080
   ```
6. Buka browser di `http://localhost:8080`.

## Pengujian Otomatis (PHPUnit)

```bash
vendor/bin/phpunit tests/feature/TiketinCoreTest.php
```
