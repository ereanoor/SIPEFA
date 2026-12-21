# Dokumentasi Teknis: Arsitektur, ERD, Alur Pengguna, dan Perbandingan Desain

## 1. Alasan Pemilihan Framework (Laravel 11) dan Arsitektur MVC

SIPEFA dibangun menggunakan **Laravel 11** (PHP 8.3) dengan arsitektur **MVC (Model–View–Controller)** yang diperkuat oleh **Service Class**, **Policy**, dan **Form Request**:

- **Alasan Pemilihan Laravel 11:**
  1. **Produktivitas & Keamanan Bawaan:** Sudah menyediakan autentikasi teruji (Laravel Breeze), proteksi CSRF otomatis, *query builder*/Eloquent ORM yang mencegah SQL injection, serta mekanisme otorisasi berbasis **Gate/Policy**.
  2. **Struktur Terstandar untuk Tim:** Pemisahan *Model* (`app/Models/`), *View* (`resources/views/`), *Controller* (`app/Http/Controllers/`), *FormRequest* (`app/Http/Requests/`), dan *Service* (`app/Services/`) memudahkan pembagian kerja antara backend, frontend, dan QA.
  3. **Dukungan Pengujian Otomatis:** Integrasi native dengan **PHPUnit** dan trait `RefreshDatabase` memungkinkan seluruh skenario kritis diuji secara cepat dan berulang.

```mermaid
flowchart LR
    Browser["Browser Pengguna (Blade + Tailwind + Alpine.js)"] --> Route["routes/web.php"]
    Route --> MW["Middleware (auth, verified, role:petugas)"]
    MW --> FR["FormRequest (Validasi & Pesan Error)"]
    FR --> Policy["Policy (ReportPolicy, LocationPolicy, UserPolicy)"]
    Policy --> Ctrl["Controller (Report, Dashboard, Recapitulation, dll.)"]
    Ctrl --> Svc["Service & Notification (DuplicateReportDetector, Notifications)"]
    Ctrl --> Model["Eloquent Models (User, Location, Report, ReportUpdate)"]
    Svc --> Model
    Model --> DB["Database MySQL / SQLite"]
```

---

## 2. Entity Relationship Diagram (ERD — 5 Entitas Berelasi)

SIPEFA menggunakan 5 tabel utama yang saling berelasi (melebihi syarat minimal 3 entitas berelasi pada Panduan):

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        enum role "pelapor | petugas"
        string password
        timestamp created_at
    }

    LOCATIONS {
        bigint id PK
        string building
        string room
        timestamp created_at
    }

    REPORTS {
        bigint id PK
        bigint user_id FK
        bigint location_id FK
        string title
        text description
        string photo_path "nullable"
        enum category "listrik|ac|proyektor|furnitur|air|jaringan|lainnya"
        enum priority "rendah|sedang|tinggi"
        enum status "baru|diverifikasi|diproses|selesai|ditolak"
        bigint duplicate_of FK "nullable self-ref"
        timestamp created_at
    }

    REPORT_UPDATES {
        bigint id PK
        bigint report_id FK
        bigint user_id FK
        enum status "baru|diverifikasi|diproses|selesai|ditolak"
        text note "nullable"
        timestamp created_at
    }

    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data "JSON payload"
        timestamp read_at "nullable"
        timestamp created_at
    }

    USERS ||--o{ REPORTS : "membuat (user_id)"
    LOCATIONS ||--o{ REPORTS : "lokasi kejadian (location_id)"
    REPORTS ||--o{ REPORT_UPDATES : "memiliki riwayat (report_id)"
    USERS ||--o{ REPORT_UPDATES : "mencatat tindak lanjut (user_id)"
    REPORTS ||--o{ REPORTS : "digabung ke induk (duplicate_of)"
    USERS ||--o{ NOTIFICATIONS : "menerima notifikasi (notifiable)"
```

**Catatan Integritas Skema:**
- `locations`: `UNIQUE(building, room)` mencegah duplikasi data ruangan, dan `reports.location_id` memakai `restrictOnDelete()` agar lokasi yang masih memiliki riwayat tiket tidak terhapus sembarangan.
- `reports`: dilengkapi *composite index* `reports_duplicate_lookup_idx(location_id, category, status, created_at)` agar pencarian laporan ganda berjalan cepat dan konsisten.

---

## 3. Alur Pengguna Utama (Pelapor & Petugas)

```mermaid
flowchart TD
    A["Pelapor Login / Register"] --> B["Isi Form Laporan + Upload Bukti Foto"]
    B --> C{"Deteksi Duplikat Aktif 7 Hari (JSON Real-Time & Server-Side)"}
    C -- "Tidak Ada Duplikat" --> D["Simpan Laporan (Status: Menunggu Verifikasi)"]
    C -- "Ada Laporan Serupa" --> E{"Pilihan Pelapor"}
    E -- "Batal" --> F["Kembali ke Daftar Laporan"]
    E -- "Tetap Kirim Laporan" --> D
    D --> G["Kirim Notifikasi ke Petugas"]
    G --> H["Petugas Verifikasi di Dashboard / Notifikasi"]
    H --> I{"Keputusan Petugas"}
    I -- "Valid" --> J["Diverifikasi -> Diproses -> Selesai"]
    I -- "Duplikat" --> K["Gabung ke Tiket Induk (Status: Ditolak + Catatan #ID)"]
    I -- "Tidak Valid" --> L["Status: Ditolak + Catatan Alasan"]
```

---

## 4. Perbandingan Dua Alternatif Rancangan & Alasan Pemilihan

### A. Perbandingan Arsitektur Aplikasi

| Kriteria | Alternatif 1 (Dipilih): Laravel 11 Monolith MVC + Blade + Alpine.js | Alternatif 2: Backend REST API Laravel + Frontend SPA (React/Vue) |
| --- | --- | --- |
| **Kecepatan Pengembangan (10–14 hari)** | Sangat cepat; routing, Blade view, validasi, dan CSRF terintegrasi dalam satu basis kode. | Lebih lambat; harus mengelola dua proyek, CORS, token autentikasi API, dan duplikasi skema validasi. |
| **Kontrol Otorisasi & Keamanan** | Policy & middleware berjalan langsung di server pada setiap request. | Memerlukan konfigurasi token Sanctum/JWT dan guard tambahan di sisi client maupun API. |
| **Interaktivitas UI** | Tetap responsif berkat **Alpine.js** (deteksi duplikat real-time, polling notifikasi petugas 20 detik, pratinjau upload foto). | Sangat interaktif namun kompleksitas build dan state management berlebihan untuk skala layanan fakultas. |
| **Kemudahan Pengujian** | Pengujian end-to-end HTTP + database cukup lewat PHPUnit Laravel tanpa server terpisah. | Membutuhkan test API terpisah + E2E browser terpisah. |

### B. Perbandingan Algoritma Deteksi Laporan Ganda (Kontribusi Orisinal)

| Kriteria | Alternatif A (Dipilih): Kueri Deterministik (`location_id + category + ACTIVE_STATUSES + 7 hari`) | Alternatif B: Pencocokan Kemiripan Teks (*Fuzzy / Levenshtein / NLP*) |
| --- | --- | --- |
| **Konsistensi & Akurasi Kontekstual** | Akurat untuk konteks fasilitas ruangan karena kerusakan sejenis (mis. AC atau proyektor di ruangan yang sama) sering ditulis dengan istilah berbeda ("AC mati", "pendingin panas"). | Rawan *false negative* bila pelapor memakai sinonim berbeda, atau *false positive* di ruangan berbeda yang memakai kata mirip. |
| **Performa & Portabilitas DB** | Sangat cepat berkat indeks `reports_duplicate_lookup_idx`, identik di MySQL 8 dan SQLite `:memory:`. | Memerlukan pemrosesan string penuh atau ekstensi *full-text* khusus per mesin database. |
| **Kontrol di Tangan Pengguna** | Tidak memblokir secara paksa; memberi peringatan dan tombol **"Tetap kirim laporan"** jika memang ada dua unit rusak di ruang yang sama. | Sulit menetapkan ambang batas (*threshold*) kemiripan yang tepat. |

---

## 5. Kontribusi Orisinal di Luar CRUD Standar

1. **Deteksi Laporan Ganda Otomatis (Real-Time + Konfirmasi Server-Side) & Penggabungan Tiket:**
   - Endpoint `GET /reports/check-duplicates` memberi peringatan langsung saat pelapor memilih lokasi dan kategori.
   - Validasi server-side di `ReportController@store` menahan penyimpanan bila ditemukan laporan aktif dalam 7 hari terakhir hingga pelapor memilih **"Tetap kirim laporan"** atau **"Batal"**.
   - Petugas dapat menggabungkan tiket duplikat melalui `PATCH /reports/{report}/duplicate` yang otomatis mengubah status menjadi `Ditolak` dengan catatan `"Digabung ke laporan #ID"`.
2. **Sistem Notifikasi Petugas & Kanal Hubungi Petugas (Chat / Permintaan Telepon):**
   - Setiap laporan baru (`NewReportSubmittedNotification`) serta aduan langsung melalui kanal chat atau permintaan telepon (`ContactPetugasNotification`) otomatis masuk ke pusat notifikasi petugas dengan polling badge unread tiap 20 detik.
3. **Bukti Foto Kerusakan & Rekapitulasi/Ekspor CSV:**
   - Pelapor dapat mengunggah bukti foto (JPG/PNG/WEBP maks. 2 MB) saat melapor, mengganti, atau menghapus selama status `Menunggu Verifikasi`.
   - Petugas dapat memantau rekapitulasi per lokasi dan kategori serta mengunduh laporan CSV atau mencetak laporan PDF langsung dari halaman Rekapitulasi.
