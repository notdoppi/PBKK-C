# Laporan Proyek: Tournament Manager (Sistem Informasi Manajemen Turnamen)

Nama : Dwinanda Rakhish Baley

NRP : 5025241198

Kelas : PBKK C

Kelompok 2 : Dwinanda Rakhish Baley, Mirza Rifai Dhiaurrahman, dan Erlangga Rizqi Dwi Raswanto

---

## 1. Ringkasan Proyek

**Tournament Manager** adalah aplikasi desktop Windows yang dirancang untuk membantu panitia menyelenggarakan dan mengelola turnamen—khususnya turnamen *esports* (dengan contoh bawaan berformat *VALORANT Champions Tour / VLR.gg*)—mulai dari pendaftaran tim, validasi peserta, pengelolaan roster pemain, penjadwalan pertandingan (manual maupun otomatis), pembaruan skor pada papan Kanban secara *real-time*, perhitungan klasemen otomatis, ekspor laporan ke Excel/PDF, hingga *backup/restore* database.

### Status Kompilasi Terakhir

Pengujian kompilasi melalui `dotnet build TournamentManager.csproj --no-restore` berhasil dengan hasil:
- **Status:** `Build succeeded`
- **Peringatan (Warnings):** `0`
- **Galat (Errors):** `0`
- **Target Output:** `bin\Debug\net10.0-windows\TournamentManager.dll`

---

## 2. Teknologi dan Dependensi

Spesifikasi teknis berdasarkan berkas [`TournamentManager.csproj`](../TournamentManager.csproj) dan [`App.xaml.cs`](../App.xaml.cs):

| Komponen | Teknologi / Paket | Versi / Konfigurasi | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| **Target Framework** | `.NET 10` (`net10.0-windows`) | `Nullable` & `ImplicitUsings` aktif | Runtime aplikasi desktop Windows (`WinExe`, `UseWPF`) |
| **UI Framework** | WPF (Windows Presentation Foundation) | `WindowChrome` tanpa border sistem | Antarmuka desktop dengan *custom title bar* |
| **UI Component Library** | `MaterialDesignThemes` | `5.1.0` | Tema Material Design 3 (Indigo / DeepPurple), `DialogHost`, `Snackbar`, `PackIcon`, `TransitioningContent` |
| **MVVM Framework** | `CommunityToolkit.Mvvm` | `8.3.2` | `ObservableObject`, `ObservableValidator`, `[ObservableProperty]`, `[RelayCommand]` |
| **Dependency Injection** | `Microsoft.Extensions.DependencyInjection` | `10.0.0` | Registrasi service, `IDbContextFactory`, dan ViewModel |
| **Database & ORM** | `Microsoft.EntityFrameworkCore.SqlServer` & `.Design` | `9.0.4` | Akses data ORM ke SQL Server LocalDB (`(localdb)\mssqllocaldb`, database `TournamentManagerDb`) |
| **Ekspor Excel** | `ClosedXML` | `0.102.3` | Menghasilkan laporan `.xlsx` (daftar tim, jadwal, klasemen) |
| **Ekspor PDF** | `QuestPDF` | `2024.10.4` (`LicenseType.Community`) | Menghasilkan dokumen `.pdf` siap cetak |
| **Lokalisasi** | `CultureInfo("id-ID")` | Dikonfigurasi di `App.OnStartup` | Format tanggal, angka, dan metadata `XmlLanguage` bahasa Indonesia |

---

## 3. Struktur Direktori Proyek

```text
TournamentManager/
├── App.xaml / App.xaml.cs          # Tema Material Design 3, kultur id-ID, DI container, seed DB
├── MainWindow.xaml / .cs           # Shell utama: WindowChrome, top bar, sidebar, transisi konten, DialogHost, Snackbar
├── TournamentManager.csproj        # Konfigurasi target net10.0-windows & NuGet packages
├── README.md                       # Panduan singkat awal proyek
├── docs/
│   ├── PRD.md                      # Product Requirements Document (spesifikasi awal v1.0)
│   └── LAPORAN.md                  # Laporan teknis implementasi aktual (dokumen ini)
├── Models/
│   ├── Enums.cs                    # RegistrationStatus, MatchStatus, TournamentType, TournamentStatus, EventType, UserRole, RosterRole
│   ├── Tournament.cs               # Entitas turnamen (multi-turnamen/musim)
│   ├── Team.cs                     # Entitas tim peserta
│   ├── Player.cs                   # Entitas anggota roster pemain esports
│   ├── Match.cs                    # Entitas pertandingan antar dua tim
│   └── MatchEvent.cs               # Entitas catatan kejadian dalam pertandingan
├── Data/
│   ├── AppDbContext.cs             # Konfigurasi DbSet, Fluent API, index unik, dan aturan delete behavior
│   └── DbInitializer.cs            # Pembuatan skema (EnsureCreated) & seed data awal VCT 2026
├── Services/
│   ├── DialogService.cs            # IDialogService & implementasi DialogHost Material Design
│   ├── ExportService.cs            # Ekspor Excel (ClosedXML) & PDF (QuestPDF) + model StandingRow
│   └── BackupService.cs            # Backup & Restore SQL Server native (.bak)
├── ViewModels/
│   ├── MainWindowViewModel.cs      # Navigasi 6 menu utama, backup/restore command, SnackbarQueue
│   ├── DashboardViewModel.cs       # Ringkasan metrik & polling pertandingan live setiap 5 detik
│   ├── TeamRegistrationViewModel.cs# Validasi form tim, CRUD, approve/reject, pencarian, ekspor
│   ├── PlayerRosterViewModel.cs    # Manajemen roster esports (maks. 5 Inti, 1 Sub, 1 Coach)
│   ├── MatchManagementViewModel.cs # Jadwal manual, papan Kanban, skor +/-, drag & drop, ekspor
│   ├── StandingsViewModel.cs       # Perhitungan klasemen format VLR.gg, filter babak, ekspor
│   └── BracketViewModel.cs         # Generator jadwal otomatis (Single Elimination, Group Stage, Round Robin)
├── Views/
│   ├── DashboardView.xaml(.cs)
│   ├── TeamRegistrationView.xaml(.cs)
│   ├── PlayerRosterView.xaml(.cs)
│   ├── MatchManagementView.xaml(.cs) # Code-behind berisi handler Drag & Drop kartu Kanban
│   ├── StandingsView.xaml(.cs)
│   ├── BracketView.xaml(.cs)
│   └── ConfirmDialog.xaml(.cs)
└── Themes/
    └── Styles.xaml                 # Palet warna, gradien kartu/sidebar, drop shadow, tipografi, style tombol jendela
```

---

## 4. Arsitektur Aplikasi

Aplikasi menerapkan arsitektur **MVVM (Model–View–ViewModel)** yang dipadukan dengan **Dependency Injection** dan **DbContext Factory Pattern**.

```text
┌─────────────────────────────────────────────────────────────────────────┐
│                             MainWindow (Shell)                          │
│  Top Bar (WindowChrome) │ Sidebar (6 Menu + Backup/Restore) │ Snackbar  │
└────────────────────────────────────┬────────────────────────────────────┘
                                     │ ContentControl + DataTemplate
                                     ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                        Views (UserControl XAML)                         │
│   Dashboard │ TeamRegistration │ PlayerRoster │ MatchManagement │ ...   │
└────────────────────────────────────┬────────────────────────────────────┘
                                     │ Data Binding & RelayCommand
                                     ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                     ViewModels (Transient via DI)                       │
│     ObservableObject / ObservableValidator + Validasi DataAnnotations   │
└───────────────┬─────────────────────────────────────────┬───────────────┘
                │ IDbContextFactory<AppDbContext>         │ Services
                ▼                                         ▼
┌───────────────────────────────┐         ┌───────────────────────────────┐
│   Data Layer (EF Core 9.0.4)  │         │  DialogService (DialogHost)   │
│  AppDbContext & DbInitializer │         │  ExportService (Excel & PDF)  │
└───────────────┬───────────────┘         │  BackupService (.bak T-SQL)   │
                │                         └───────────────┬───────────────┘
                ▼                                         ▼
┌─────────────────────────────────────────────────────────────────────────┐
│              SQL Server LocalDB ((localdb)\mssqllocaldb)                │
│                       Database: TournamentManagerDb                     │
└─────────────────────────────────────────────────────────────────────────┘
```

### Pola Teknis Utama

1. **Resolusi ViewModel via DI & DataTemplate:**
   - `MainWindowViewModel` didaftarkan sebagai `Singleton`, sedangkan seluruh ViewModel halaman (`DashboardViewModel`, `TeamRegistrationViewModel`, `PlayerRosterViewModel`, `MatchManagementViewModel`, `StandingsViewModel`, `BracketViewModel`) didaftarkan sebagai `Transient` di `App.ConfigureServices`.
   - Setiap perpindahan menu memanggil `(CurrentViewModel as IDisposable)?.Dispose()` pada halaman lama (penting untuk menghentikan `DispatcherTimer` di `DashboardViewModel`) lalu me-resolve instance ViewModel baru agar data selalu segar.
   - `MainWindow.xaml` memetakan setiap tipe ViewModel ke `UserControl` yang sesuai di dalam `<materialDesign:TransitioningContent>` dengan animasi `SlideInFromBottom` berdurasi `0.45` detik.
2. **Akses Database Aman (`IDbContextFactory<AppDbContext>`):**
   - Setiap operasi database membuka `DbContext` berumur pendek (`await using var db = await _factory.CreateDbContextAsync();`), menghindari konflik konkurensi `DbContext` pada aplikasi desktop berumur panjang serta menggunakan `.AsNoTracking()` untuk query pembacaan.
3. **Code-Behind Minimal:**
   - Seluruh logika bisnis berada di ViewModel dan Service. Code-behind hanya dipakai untuk kontrol jendela tanpa border (`MainWindow.xaml.cs`) dan mekanisme *Drag & Drop* WPF pada papan Kanban (`MatchManagementView.xaml.cs`).

---

## 5. Desain Basis Data & Model Entitas

Database menggunakan **SQL Server LocalDB** dengan *connection string*:
`Server=(localdb)\mssqllocaldb;Database=TournamentManagerDb;Trusted_Connection=True;MultipleActiveResultSets=true;TrustServerCertificate=True;`

### 5.1 Daftar Entitas (`Models/` & `AppDbContext.cs`)

1. **`Tournament`** (`Tournaments`)
   - Kolom: `Id` (PK), `Name` (required, max 150), `Description` (max 500), `Type` (`TournamentType` disimpan sebagai string max 30), `Status` (`TournamentStatus` string max 20), `StartDate`, `EndDate` (nullable), `IsActive`.
   - Relasi: `1-to-Many` ke `Team` dan `Match` (`OnDelete(DeleteBehavior.SetNull)`).

2. **`Team`** (`Teams`)
   - Kolom: `Id` (PK), `Name` (required, max 100, **Unique Index**), `CaptainName` (required, max 100), `Contact` (required, max 20), `RegisteredAt`, `Status` (`RegistrationStatus` string max 20), `LogoPath` (nullable, max 500), `TournamentId` (FK nullable).
   - Relasi: `1-to-Many` ke `Player` (`Cascade` delete).

3. **`Player`** (`Players`)
   - Kolom: `Id` (PK), `TeamId` (FK), `Name` (required, max 100), `InGameName` (max 50), `Role` (`RosterRole` string max 20: `Main`, `Sub`, `Coach`), `JerseyNumber`, `Position` (max 50), `IsActive`.
   - Properti terkomputasi (tidak dipetakan ke DB): `RoleDisplayName` (`Pemain Inti`, `Cadangan (Sub)`, `Pelatih (Coach)`), `DisplayName`.

4. **`Match`** (`Matches`)
   - Kolom: `Id` (PK), `TeamAId` (FK), `TeamBId` (FK), `Round` (required, max 60), `ScoreA`, `ScoreB`, `Status` (`MatchStatus` string max 20: `NotStarted`, `InProgress`, `Completed`), `ScheduledAt`, `StartedAt` (nullable), `FinishedAt` (nullable), `GroupName` (nullable, max 50), `TournamentId` (FK nullable).
   - Aturan FK: `TeamA` dan `TeamB` menggunakan `DeleteBehavior.Restrict` sehingga tim yang sudah bertanding tidak bisa terhapus secara tidak sengaja.
   - Properti terkomputasi: `TeamAName`, `TeamBName`, `ScoreText`, `WinnerText`, `ElapsedText`.

5. **`MatchEvent`** (`MatchEvents`)
   - Kolom: `Id` (PK), `MatchId` (FK, `Cascade` delete), `TeamId` (FK nullable, `NoAction`), `PlayerId` (FK nullable, `NoAction`), `EventType` (`EventType` string max 20), `Minute`, `Note` (max 200), `RecordedAt`.
   - Properti terkomputasi: `EventLabel`, `TimelineText`.

### 5.2 Data Awal (*Seeding* di `DbInitializer.cs`)

Saat aplikasi pertama kali dijalankan dan tabel `Teams` masih kosong, `DbInitializer.Seed` otomatis membuat:
- **1 Turnamen:** *VALORANT Champions Tour 2026 (VCT)* (`GroupStage`, `Active`).
- **8 Tim Esports:** *Paper Rex*, *Sentinels*, *Fnatic*, *DRX*, *Gen.G Esports*, *RRQ* (`Approved`), *BOOM Esports* (`Pending`), dan *Team Secret* (`Rejected`).
- **14 Anggota Roster:** 7 anggota lengkap untuk *Paper Rex* (5 Inti, 1 Sub, 1 Coach) dan 7 anggota lengkap untuk *Sentinels*.
- **6 Pertandingan:** 2 `Completed` (*Paper Rex vs Sentinels* `2:1`, *Fnatic vs DRX* `2:0`), 2 `InProgress` (*Gen.G Esports vs RRQ* `1:0`, *Sentinels vs DRX* `0:1`), dan 2 `NotStarted` (*Winners Match*, *Decider Match*).
- **5 Kejadian Pertandingan (`MatchEvent`):** Contoh kejadian pada pertandingan pertama.

---

## 6. Fitur & Modul Fungsional

### 6.1 Shell, Navigasi, & Utilitas Database (`MainWindow`)
- **Custom Window:** Jendela tanpa border standar Windows (`WindowStyle="None"`) dengan `WindowChrome` (`CaptionHeight="56"`, `ResizeBorderThickness="6"`), ukuran awal `1320×780` (minimum `1080×640`), serta tombol Minimize, Maximize/Restore, dan Close.
- **Sidebar Navigasi (6 Menu):** *Dashboard*, *Registrasi Tim*, *Roster Pemain*, *Manajemen Pertandingan*, *Klasemen*, dan *Bracket & Otomatisasi*.
- **Backup & Restore Database:** Tombol langsung di bagian bawah sidebar yang memanggil `BackupService`:
  - *Backup:* Menjalankan T-SQL `BACKUP DATABASE [TournamentManagerDb] TO DISK` ke file `.bak` pilihan pengguna.
  - *Restore:* Menampilkan dialog konfirmasi peringatan penimpaan data, lalu beralih ke `master`, memutus koneksi aktif (`SET SINGLE_USER WITH ROLLBACK IMMEDIATE`), menjalankan `RESTORE DATABASE ... WITH REPLACE`, mengembalikan ke `MULTI_USER`, dan memuat ulang ViewModel aktif.

### 6.2 Dashboard (`DashboardView` & `DashboardViewModel`)
- **3 Kartu Ringkasan (*Summary Cards*):**
  1. **Total Pendaftar** (`GradientIndigoBrush`) — total seluruh tim di database.
  2. **Pertandingan On Progress** (`GradientAmberBrush`) — jumlah pertandingan berstatus `InProgress`.
  3. **Pertandingan Selesai** (`GradientEmeraldBrush`) — jumlah pertandingan berstatus `Completed`.
- **Tabel Pertandingan Sedang Berjalan:** Menampilkan babak, Tim A, skor (`ScoreText`), Tim B, jam mulai (`StartedAt`), dan durasi berjalan (`ElapsedText`), dilengkapi titik indikator **LIVE** merah berkedip (`Storyboard` animasi opacity) serta *empty state* jika tidak ada pertandingan aktif.
- **Auto-Refresh 5 Detik:** Menggunakan `DispatcherTimer` dengan interval 5 detik; menampilkan waktu pembaruan terakhir (`LastUpdated`). Kegagalan query ditangkap agar dashboard tidak *crash*.

### 6.3 Registrasi Tim (`TeamRegistrationView` & `TeamRegistrationViewModel`)
- **Form Validasi Real-Time (`ObservableValidator`):**
  - `TeamName`: wajib, 3–100 karakter, pengecekan duplikat di database saat simpan.
  - `CaptainName`: wajib, 3–100 karakter.
  - `Contact`: wajib, pola regex `^[0-9+\-\s]{8,16}$`.
  - `RegisteredAt`: wajib diisi (default hari ini).
- **Operasi CRUD & Validasi Status:**
  - Tim baru masuk dengan status `Pending` (*Menunggu*).
  - Aksi baris pada `DataGrid`: **Approve** (tersembunyi jika sudah `Approved`), **Reject** (tersembunyi jika sudah `Rejected`), **Edit** (memuat data ke form dengan tombol *Simpan Perubahan* dan *Batal Edit*), serta **Delete** (dengan dialog konfirmasi; ditolak jika tim sudah terlibat dalam pertandingan).
- **Pencarian & Ekspor:** Filter instan berdasarkan nama tim atau kapten via `ICollectionView`, serta ekspor daftar tim ke **Excel (.xlsx)** dan **PDF (.pdf)**.

### 6.4 Roster Pemain (`PlayerRosterView` & `PlayerRosterViewModel`)
- Memuat daftar tim berstatus `Approved` pada dropdown pilihan tim.
- **Aturan Kuota Roster Esports:** Maksimal **7 anggota** per tim dengan pembagian:
  - `RosterRole.Main` (Pemain Inti): maks. **5**
  - `RosterRole.Sub` (Cadangan): maks. **1**
  - `RosterRole.Coach` (Pelatih): maks. **1**
- **Validasi:** Nama asli (2–100 karakter), In-Game Name/IGN (wajib, maks. 50 karakter), serta pengecekan IGN unik dalam satu tim.
- Menampilkan ringkasan kuota (`Inti: X/5 · Sub: Y/1 · Coach: Z/1`), chip warna per peran, dan aksi Edit/Hapus roster.

### 6.5 Manajemen Pertandingan (`MatchManagementView` & `MatchManagementViewModel`)
- **Penjadwalan Manual:** Memilih Tim A & Tim B (hanya tim `Approved`, validasi `TeamA != TeamB`), nama babak (`Round`), tanggal, dan jam (`TimePicker` 24 jam).
- **Papan Kanban 3 Kolom:**
  1. **Belum Mulai (`NotStarted`)**: Tombol *Mulai* (mencatat `StartedAt` dan memindahkan ke `InProgress`) dan *Batalkan/Hapus* (dengan konfirmasi).
  2. **On Progress (`InProgress`)**: Tombol `+` dan `-` skor per tim (minimal `0`, langsung tersimpan ke SQL Server) dan tombol *Akhiri Pertandingan* (dengan konfirmasi, mencatat `FinishedAt`).
  3. **Selesai (`Completed`)**: Menampilkan label pemenang (`WinnerText`) atau *"Hasil seri"*.
- **Drag & Drop Kartu:** Pengguna dapat menyeret kartu pertandingan dari kolom *Belum Mulai* ke *On Progress*, atau dari *On Progress* ke *Selesai* (dengan dialog konfirmasi).
- **Pencarian, Filter, & Ekspor:** Filter berdasarkan teks (nama tim/babak) dan dropdown babak, serta ekspor jadwal ke **Excel** dan **PDF**.

### 6.6 Klasemen (`StandingsView` & `StandingsViewModel`)
- Menghitung klasemen secara otomatis dari pertandingan berstatus `Completed` (serta mengikutsertakan seluruh tim `Approved` meskipun belum bertanding).
- **Format Penilaian Standar VLR.gg:**
  - `Match W - L`, `Win %`, `Map W - L` (diakumulasikan dari `ScoreA`/`ScoreB`), `Map Diff (Δ)`, dan `Points` (`1 Match Win = 1 Poin`).
  - **Aturan Pengurutan:** `Points DESC` → `MapDiff DESC` → `MapsWon DESC` → `TeamName ASC`.
- Dilengkapi filter per babak, tombol muat ulang (*Refresh*), serta ekspor klasemen ke **Excel** dan **PDF** (pada PDF dan Excel, 2 peringkat teratas diberi sorotan warna hijau muda `#D1FAE5`).

### 6.7 Bracket & Penjadwalan Otomatis (`BracketView` & `BracketViewModel`)
- Membuat jadwal pertandingan secara instan untuk semua tim berstatus `Approved` (diacak menggunakan `Guid.NewGuid()`), dengan konfigurasi tanggal mulai (dimulai pukul `08:00`) dan jeda antar pertandingan (default `90` menit).
- **3 Format yang Didukung:**
  1. `SingleElimination`: Memasangkan tim secara berpasangan (`2 tim per pertandingan`).
  2. `GroupStage`: Membagi tim ke dalam `NumberOfGroups` grup (`Grup A`, `Grup B`, dst.) lalu membuat jadwal *round-robin* di dalam masing-masing grup.
  3. `RoundRobin`: Membuat jadwal semua tim saling bertemu satu kali.
- Menyediakan tombol **Reset Belum Mulai** untuk menghapus seluruh pertandingan berstatus `NotStarted` setelah konfirmasi pengguna.

---

## 7. Panduan Menjalankan Aplikasi

### Prasyarat
- **OS:** Windows 10 (1809+) atau Windows 11
- **SDK/Runtime:** [.NET 10 SDK](https://dotnet.microsoft.com/download/dotnet/10.0)
- **Database:** SQL Server LocalDB (`(localdb)\mssqllocaldb`, biasanya terpasang bersama Visual Studio / SQL Server Express LocalDB)

### Langkah Menjalankan via CLI
```powershell
cd "c:\nanda\ITS\SEMESTER 5\PBKK\TournamentManager"
dotnet restore
dotnet build
dotnet run
```
Saat pertama kali dijalankan, `DbInitializer.Seed` otomatis membuat database `TournamentManagerDb` pada instance `(localdb)\mssqllocaldb` beserta data contoh turnamen *VCT 2026*.

---
