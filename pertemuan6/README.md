# Laporan Hands On Student Registration Terhubung Dengan SQL Server

Laporan dokumentasi pengerjaan **Hands-On Lab 2** pada mata kuliah **PBKK / .NET Programming with C#**: membangun aplikasi desktop **WPF (Windows Presentation Foundation)** berbasis **.NET 10** yang terhubung ke **SQL Server** menggunakan **ADO.NET** (`Microsoft.Data.SqlClient`) untuk menampilkan data mahasiswa (`Students`) yang di-*join* dengan data program studi (`Programs`) ke dalam `DataGrid`.

---

## 1. Informasi Lingkungan & Teknologi

| Komponen | Spesifikasi / Versi |
| :--- | :--- |
| **IDE** | Visual Studio 2026 (`v18.11.0`) |
| **Target Framework** | `.NET 10` (`net10.0-windows`) |
| **UI Framework** | WPF (Windows Presentation Foundation) |
| **Bahasa Pemrograman** | C# (`Nullable` & `ImplicitUsings` aktif) |
| **Akses Data (ADO.NET)** | `Microsoft.Data.SqlClient` versi `8.0.0` |
| **Database Server** | SQL Server LocalDB (`(localdb)\MSSQLLocalDB`) |
| **Nama Database** | `StudentRegistrationDB` |

---

## 2. Tujuan Praktikum

1. Membuat project WPF menggunakan C# pada `.NET 10`.
2. Menghubungkan aplikasi WPF dengan SQL Server menggunakan ADO.NET.
3. Membuat class model `Student` dan `Program`.
4. Menerapkan pola *Repository* melalui `StudentRepository`.
5. Menyusun *connection string* yang sesuai dengan instance SQL Server lokal.
6. Mengambil data dari SQL Server menggunakan `SqlConnection`, `SqlCommand`, dan `SqlDataReader`.
7. Menampilkan hasil query ke komponen `DataGrid` melalui *Data Binding* di WPF.

---

## 3. Arsitektur & Alur Data

Aplikasi dibagi menjadi tiga lapisan tanggung jawab (*UI*, *Data Access / Repository*, dan *Database*):

```text
┌─────────────────────────────┐
│        MainWindow           │  (WPF UI: MainWindow.xaml & MainWindow.xaml.cs)
└──────────────┬──────────────┘
               │ memanggil GetAll() & binding ke ItemsSource
               ▼
┌─────────────────────────────┐
│     StudentRepository       │  (Data Access: Repositories/StudentRepository.cs)
└──────────────┬──────────────┘
               │ SqlConnection + SqlCommand + SqlDataReader
               ▼
┌─────────────────────────────┐
│          ADO.NET            │  (Microsoft.Data.SqlClient v8.0.0)
└──────────────┬──────────────┘
               │ SQL SELECT ... INNER JOIN
               ▼
┌─────────────────────────────┐
│   SQL Server (LocalDB)      │  StudentRegistrationDB (Programs, Students)
└─────────────────────────────┘
```

### Alur Eksekusi Pengambilan Data
1. User menjalankan aplikasi WPF (`MainWindow` diinisialisasi).
2. `MainWindow` membuat instance `StudentRepository` dan memanggil `LoadStudents()`.
3. `StudentRepository.GetAll()` membuka koneksi ke SQL Server melalui `SqlConnection`.
4. `SqlCommand` mengeksekusi query `SELECT ... FROM Students s INNER JOIN Programs p ON s.ProgramId = p.ProgramId ORDER BY s.StudentId;`.
5. `ExecuteReader()` mengembalikan `SqlDataReader` untuk membaca baris data satu per satu.
6. Setiap baris dipetakan menjadi objek `Student` (termasuk pengecekan `IsDBNull` untuk kolom opsional `BirthDate`, `Address`, `PhoneNumber`, dan `UpdatedAt`).
7. Seluruh objek dikumpulkan ke `List<Student>`, lalu dijadikan `StudentDataGrid.ItemsSource` agar tampil pada `DataGrid`.

---

## 4. Struktur Project

```text
StudentRegistration/
├── Models/
│   ├── Program.cs                  # Model data program studi (tabel Programs)
│   └── Student.cs                  # Model data mahasiswa (tabel Students + ProgramName)
├── Repositories/
│   └── StudentRepository.cs        # Logika akses database SQL Server via ADO.NET
├── App.xaml                        # Konfigurasi resource & startup WPF
├── App.xaml.cs                     # Code-behind App
├── AssemblyInfo.cs                 # Metadata assembly WPF
├── MainWindow.xaml                 # Desain UI (Header, Tombol Refresh, DataGrid)
├── MainWindow.xaml.cs              # Event handler UI & pemanggilan repository
├── StudentRegistration.csproj      # Konfigurasi project .NET 10 & NuGet reference
├── StudentRegistration.slnx        # File solution Visual Studio
└── README.md                       # Laporan hands-on
```

---

## 5. Ringkasan Implementasi

### A. Konfigurasi Project (`StudentRegistration.csproj`)
Project menargetkan `net10.0-windows` dengan dukungan WPF dan package `Microsoft.Data.SqlClient` versi `8.0.0`:

```xml
<Project Sdk="Microsoft.NET.Sdk">
  <PropertyGroup>
    <OutputType>WinExe</OutputType>
    <TargetFramework>net10.0-windows</TargetFramework>
    <Nullable>enable</Nullable>
    <ImplicitUsings>enable</ImplicitUsings>
    <UseWPF>true</UseWPF>
  </PropertyGroup>

  <ItemGroup>
    <PackageReference Include="Microsoft.Data.SqlClient" Version="8.0.0" />
  </ItemGroup>
</Project>
```

### B. Database (`StudentRegistrationDB`)
Database dibuat pada instance `(localdb)\MSSQLLocalDB` dengan dua tabel berelasi:
- **`Programs`**: `ProgramId` (PK), `ProgramCode`, `ProgramName`, `IsActive`.
- **`Students`**: `StudentId` (PK), `NIM`, `Name`, `ProgramId` (FK ke `Programs.ProgramId`), `BirthDate`, `Address`, `PhoneNumber`, `CreatedAt`, `UpdatedAt`.

### C. Layer Model (`Models/`)
- **`Student.cs`**: Merepresentasikan entitas mahasiswa beserta properti `ProgramName` untuk menampung hasil `INNER JOIN` dengan tabel `Programs`.
- **`Program.cs`**: Merepresentasikan entitas program studi (`ProgramId`, `ProgramCode`, `ProgramName`, `IsActive`).

### D. Layer Repository (`Repositories/StudentRepository.cs`)
Menggunakan *connection string* menuju LocalDB:

```csharp
private readonly string _connectionString =
    @"Server=(localdb)\MSSQLLocalDB;
      Database=StudentRegistrationDB;
      Trusted_Connection=True;
      TrustServerCertificate=True;";
```

Method `GetAll()` menggunakan blok `using` untuk memastikan `SqlConnection`, `SqlCommand`, dan `SqlDataReader` ditutup otomatis setelah selesai membaca data, serta `reader.GetOrdinal(...)` dan `reader.IsDBNull(...)` untuk mencegah error saat kolom bernilai `NULL`.

### E. Layer UI (`MainWindow.xaml` & `MainWindow.xaml.cs`)
- **`MainWindow.xaml`**: Menampilkan judul `"Student Registration"`, tombol `"Refresh"` (`Click="RefreshButton_Click"`), dan `DataGrid` (`StudentDataGrid`) dengan `AutoGenerateColumns="False"`, `IsReadOnly="True"`, dan `CanUserAddRows="False"`. Kolom yang di-*bind*:
  - `ID` → `{Binding StudentId}`
  - `NIM` → `{Binding NIM}`
  - `Nama` → `{Binding Name}`
  - `Program Studi` → `{Binding ProgramName}`
  - `Tanggal Lahir` → `{Binding BirthDate, StringFormat=dd/MM/yyyy}`
  - `No. Telepon` → `{Binding PhoneNumber}`
- **`MainWindow.xaml.cs`**: Memuat data mahasiswa saat aplikasi dibuka dan saat tombol **Refresh** ditekan, serta membungkus pemanggilan database dengan `try-catch` yang menampilkan `MessageBox` apabila terjadi error koneksi/query.

---

## 6. Hasil Pengujian & Catatan Troubleshooting

### Kendala yang Ditemui dan Solusinya
1. **Error saat pertama kali dijalankan:**
   ```text
   Cannot open database "StudentRegistrationDB" requested by the login. The login failed.
   Login failed for user 'NANDA\nanda baley'.
   ```
   - **Penyebab:** Database `StudentRegistrationDB` belum tersedia di instance SQL Server yang dituju, serta instance SQL Server aktif di komputer adalah `(localdb)\MSSQLLocalDB` (bukan `.\SQLEXPRESS`).
   - **Solusi:**
     1. Membuat database `StudentRegistrationDB` beserta tabel `Programs`, `Students`, dan 5 data awal pada `(localdb)\MSSQLLocalDB`.
     2. Mengubah `Server=` pada `_connectionString` di `Repositories/StudentRepository.cs` menjadi `Server=(localdb)\MSSQLLocalDB;`.

### Hasil Akhir
- Aplikasi berhasil di-*build* dan dijalankan pada `.NET 10`.
- Jendela **Student Registration** terbuka tanpa error.
- Seluruh data mahasiswa (5 baris data beserta nama program studi hasil `INNER JOIN`) tampil pada `DataGrid`.
- Tombol **Refresh** berfungsi memuat ulang data dari SQL Server.

---

## 7. Cara Menjalankan Project

1. Pastikan instance SQL Server `(localdb)\MSSQLLocalDB` memiliki database `StudentRegistrationDB` dengan tabel `Programs` dan `Students`.
2. Buka `StudentRegistration.slnx` di Visual Studio.
3. Tekan **`F5`** (atau klik **Start**) untuk menjalankan aplikasi.

---

