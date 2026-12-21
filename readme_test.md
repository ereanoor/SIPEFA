# SIPEFA — Sistem Pelaporan Fasilitas Rusak

**SIPEFA** adalah aplikasi web berbasis **Laravel 11** untuk mendigitalisasi pelaporan kerusakan fasilitas kampus (AC, proyektor, listrik, jaringan, furnitur, sanitasi, dan lainnya) sebagai tiket terstruktur dengan status, prioritas, riwayat tindak lanjut, serta deteksi laporan ganda otomatis.

Dibangun untuk Project Akhir mata kuliah **Pemrograman Berbasis Kerangka Kerja**, Program Studi Informatika, Fakultas Teknik, **Universitas Bengkulu**.

---

## Latar Belakang & Tujuan

Pengelolaan laporan kerusakan fasilitas di lingkungan kampus sering kali dilakukan secara manual melalui pesan singkat atau catatan lisan yang tidak terpusat. Akibatnya:
- Laporan mudah tenggelam atau terlupa tanpa kepastian status pengerjaan.
- Terjadi **laporan ganda** ketika beberapa mahasiswa/dosen melaporkan kerusakan yang sama di ruangan yang sama.
- Petugas kesulitan memprioritaskan perbaikan berdasarkan urgensi dan lokasi gedung.

**SIPEFA** hadir untuk menyederhanakan alur pelaporan tersebut dengan menyediakan satu pintu pencatatan tiket, mekanisme deteksi duplikat otomatis, pembaruan riwayat tindak lanjut yang transparan, serta pengelolaan master lokasi dan pengguna.

---

## Fitur Utama

### 1. Pelapor (Mahasiswa / Dosen)
- **Autentikasi lengkap**: Registrasi akun (otomatis berperan `pelapor`), login, logout, dan profil dasar melalui Laravel Breeze.
- **Manajemen laporan pribadi**: Membuat laporan kerusakan fasilitas dan melihat daftar serta detail **laporan miliknya sendiri**.
- **Sunting & batalkan**: Mengedit atau membatalkan laporan sendiri **selama status masih `baru`**.
- **Transparansi tindak lanjut**: Melihat riwayat pembaruan (`report_updates`), perubahan status/prioritas, catatan petugas, dan informasi penggabungan duplikat.
- **Deteksi laporan ganda (Duplicate Detection)**: Mendapatkan peringatan otomatis saat mengisi form maupun sebelum laporan disimpan jika terdapat laporan aktif serupa dalam **7 hari terakhir**, lengkap dengan pilihan **"Tetap kirim laporan"** atau **"Batal"**.

### 2. Petugas
- **Dashboard ringkasan**: Melihat jumlah laporan per status (`baru`, `diproses`, `selesai`, `ditolak`) serta antrean laporan terbaru yang perlu ditangani.
- **Daftar & filter laporan**: Melihat **semua laporan** dengan filter berdasarkan `status`, `prioritas`, `kategori`, dan `lokasi`, lengkap dengan paginasi.
- **Tindak lanjut terstruktur**: Memperbarui `status`, `prioritas`, dan menambahkan catatan tindak lanjut (otomatis tercatat di `report_updates`). Status `selesai` dikunci agar alur tiket tidak mundur.
- **Penggabungan laporan duplikat**: Menandai laporan sebagai **duplikat** dari laporan induk lain (otomatis mengubah status menjadi `ditolak` dengan catatan `"Digabung ke laporan #ID"`).
- **CRUD Lokasi (`locations`)**: Mengelola data master gedung dan ruangan dengan validasi kombinasi unik `building + room`.
- **CRUD Pengguna (`users`)**: Mengelola akun pelapor/petugas (menambah akun, mengubah peran/kata sandi, dan menghapus akun).

### 3. Keamanan & Validasi
- **Otorisasi berlapis**: Middleware `role` (`EnsureUserHasRole`) dan Laravel Policy (`ReportPolicy`, `LocationPolicy`, `UserPolicy`) untuk memastikan isolasi hak akses sisi server.
- **Validasi terpusat**: Seluruh input penting divalidasi melalui **Form Request** di sisi server.
- **Proteksi standar Laravel**: CSRF protection pada setiap form, proteksi *mass assignment* (`$fillable`), serta *password hashing* (bcrypt/argon).
- **Halaman error kustom**: Penanganan tampilan yang informatif untuk `403 Forbidden` dan `404 Not Found`.

---

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| **Backend** | Laravel 11 (PHP 8.2+), arsitektur MVC + Service Class |
| **Frontend** | Blade + Tailwind CSS + Alpine.js (via Laravel Breeze) |
| **Database** | MySQL (dengan fallback SQLite untuk pengembangan lokal & testing) |
| **Autentikasi** | Laravel Breeze |
| **Testing** | PHPUnit (`RefreshDatabase`) |
| **Build Tool** | Vite + NPM |

---

## Alur Kerja & Status Tiket

1. **Pembuatan laporan (`baru`)**: Pelapor mengisi lokasi, kategori, prioritas usulan/deskripsi kerusakan. Sistem memeriksa potensi laporan aktif serupa dalam 7 hari terakhir.
2. **Verifikasi & penindakan (`diproses`)**: Petugas meninjau laporan, menyesuaikan prioritas bila perlu, dan mencatat progres penanganan di `report_updates`.
3. **Penyelesaian (`selesai`)**: Perbaikan telah tuntas. Status dikunci agar tidak dapat dikembalikan ke `baru` atau `diproses`.
4. **Penolakan / Duplikat (`ditolak`)**: Laporan ditolak dengan alasan tercatat, atau digabung ke laporan induk melalui mekanisme duplikat (`"Digabung ke laporan #ID"`).

---

## Struktur Database & Tabel Utama

| Tabel | Fungsi Utama |
| --- | --- |
| `users` | Menyimpan akun pengguna beserta peran (`pelapor` / `petugas`). |
| `locations` | Data master gedung dan ruangan (kombinasi unik `building + room`). |
| `reports` | Tiket laporan kerusakan (relasi ke `users` dan `locations`, `category`, `status`, `priority`, referensi duplikat jika ada). |
| `report_updates` | Riwayat kronologis perubahan status, prioritas, catatan petugas, dan penggabungan duplikat. |

---

## Struktur Direktori Ringkas

```text
sipefa/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controller laporan, dashboard, lokasi, user
│   │   ├── Middleware/        # EnsureUserHasRole (role middleware)
│   │   └── Requests/          # Form Request validation
│   ├── Models/                # User, Location, Report, ReportUpdate
│   ├── Policies/              # ReportPolicy, LocationPolicy, UserPolicy
│   └── Services/              # Service class (mis. deteksi laporan ganda)
├── database/
│   ├── migrations/            # Skema tabel database
│   └── seeders/               # UserSeeder, LocationSeeder, ReportSeeder
├── resources/
│   └── views/                 # Blade templates (layouts, reports, locations, users, errors)
├── routes/
│   └── web.php                # Definisi route aplikasi & middleware
└── tests/
    └── Feature/               # Feature test (PHPUnit)
```

---

## Instalasi Lokal

1. **Clone repository & masuk ke folder proyek** (jika belum):
   ```bash
   git clone <url-repository-anda>
   cd sipefa
   ```

2. **Pasang dependensi PHP**:
   ```bash
   composer install
   ```

3. **Salin berkas environment dan atur konfigurasi**:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan koneksi database pada `.env` (MySQL `DB_DATABASE=sipefa`, atau aktifkan `DB_CONNECTION=sqlite` jika memakai SQLite), serta isi kata sandi seeder lokal pada variabel:
   ```env
   SIPEFA_SEED_PASSWORD=isi-kata-sandi-lokal-anda
   ```
   > Jangan pernah mengunggah kata sandi asli atau file `.env` ke dalam repository publik.

4. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate --seed
   ```

6. **Pasang dan build aset frontend**:
   ```bash
   npm install && npm run build
   ```

7. **Jalankan server lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Demo (Data Sintetis)

Seeder (`UserSeeder`) membuat akun contoh non-pribadi berikut menggunakan kata sandi dari `SIPEFA_SEED_PASSWORD` di `.env` (jika `SIPEFA_SEED_PASSWORD` dikosongkan saat seeding, kata sandi acak sementara akan ditampilkan di output terminal):

| Peran | Email | Keterangan |
| --- | --- | --- |
| `petugas` | `petugas@example.test` | Akses penuh semua laporan, ubah status/duplikat, CRUD lokasi & pengguna |
| `pelapor` | `pelapor1@example.test` | Pelapor demo 1 (membuat & memantau laporan milik sendiri) |
| `pelapor` | `pelapor2@example.test` | Pelapor demo 2 |
| `pelapor` | `pelapor3@example.test` | Pelapor demo 3 |

Data awal juga menyertakan **10 lokasi** di lingkungan Fakultas Teknik dan **18 laporan** lintas status/kategori/prioritas, termasuk **2 pasangan laporan aktif** yang berpotensi duplikat untuk memudahkan pengujian fitur deteksi laporan ganda.

---

## Menjalankan Pengujian (Testing)

Jalankan rangkaian *feature test* PHPUnit menggunakan:
```bash
php artisan test
```
Pengujian menggunakan trait `RefreshDatabase` sehingga aman dijalankan tanpa merusak data pada database pengembangan utama (pastikan konfigurasi `phpunit.xml` mengarah ke database testing / SQLite `:memory:`).

---

## Troubleshooting Singkat

- **Tampilan CSS/JS tidak berubah**: Jalankan ulang `npm run build` atau gunakan `npm run dev` selama pengembangan lokal.
- **Error `419 Page Expired`**: Pastikan halaman direfresh dan cookie/session lokal aktif (`php artisan config:clear`).
- **Gagal migrasi MySQL**: Pastikan service MySQL berjalan dan nama database `sipefa` sudah dibuat sesuai konfigurasi `.env`.
- **Ingin mereset data demo**: Jalankan `php artisan migrate:fresh --seed` *(hanya untuk lingkungan lokal, semua data lama akan dihapus)*.

---

## Lisensi & Catatan Akademik

Proyek ini dibuat untuk keperluan akademik mata kuliah **Pemrograman Berbasis Kerangka Kerja**, Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu.