# Arsitektur MVC & Alur Request — SIPEFA

Aplikasi **SIPEFA** dibangun di atas arsitektur **Model-View-Controller (MVC)** Laravel 11 yang diperkuat dengan lapisan **Middleware**, **Form Request**, **Policy**, dan **Service Class** (`DuplicateReportDetector`).

```mermaid
flowchart TD
    User["Pengguna (Pelapor / Petugas)"] -->|"HTTP Request + CSRF"| Router["routes/web.php"]
    Router -->|"auth, verified, role:petugas"| Middleware["Middleware: Auth & EnsureUserHasRole"]

    Middleware -->|"Request Terotorisasi"| Controllers["Controllers"]
    Middleware -->|"Belum Login / Salah Peran"| ErrorResp["Redirect /login atau 403"]

    subgraph AppLayer["Lapisan Aplikasi (app/)"]
        Controllers -->|"Validasi Input & Auth"| Requests["Form Requests (Store/Update/Status/Duplicate)"]
        Controllers -->|"Cek Kepemilikan & Status"| Policies["Policies (ReportPolicy, LocationPolicy)"]
        Controllers -->|"Deteksi & Gabung Duplikat"| Service["Service: DuplicateReportDetector"]
        Requests -->|"Lolos Validasi"| Controllers
        Controllers -->|"Query / Transaksi"| Models["Eloquent Models (User, Location, Report, ReportUpdate)"]
        Service -->|"Query Deterministik 7 Hari"| Models
    end

    Models -->|"PDO / Binding Parameter"| DB[("Database: MySQL / SQLite")]
    Controllers -->|"Data View & Flash Message"| Views["Blade Views + Tailwind CSS + Alpine.js"]
    Views -->|"HTML / JSON Response"| User
```

## Tanggung Jawab Tiap Lapisan

1. **Routing & Middleware (`routes/web.php`, `EnsureUserHasRole`)**
   - Mengelompokkan rute autentikasi (Breeze), rute laporan (`reports.*`), dan rute khusus petugas (`locations.*`, `reports.status.update`, `reports.duplicate.mark`) dengan middleware `role:petugas`.
2. **Form Request (`app/Http/Requests/`)**
   - Memvalidasi panjang judul/deskripsi, keberadaan `location_id`, nilai enum `category`/`priority`/`status`, keunikan kombinasi `building + room`, serta aturan transisi status agar tidak mundur dari `selesai`.
3. **Policy (`app/Policies/`)**
   - `ReportPolicy` menegakkan kepemilikan tiket (`pelapor` hanya melihat miliknya dan hanya dapat mengedit/membatalkan saat status `baru`).
   - `LocationPolicy` membatasi pengelolaan lokasi hanya untuk `petugas`.
4. **Service Class (`app/Services/DuplicateReportDetector.php`)**
   - Memisahkan logika bisnis deteksi laporan ganda berbasis query deterministik (lokasi + kategori sama, status `baru`/`diproses`, rentang 7 hari) dan transaksi penggabungan duplikat.
5. **Models & Views (`app/Models/`, `resources/views/`)**
   - Model mendefinisikan relasi Eloquent dan `$fillable` untuk proteksi mass assignment; Blade merender antarmuka responsif dengan proteksi CSRF (`@csrf`) dan `old()` input.
