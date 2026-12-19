# SIPEFA — Sistem Pelaporan Fasilitas Rusak

**SIPEFA** adalah aplikasi web berbasis **Laravel 11** untuk mendigitalisasi pelaporan kerusakan fasilitas kampus (AC, proyektor, listrik, jaringan, furnitur, sanitasi, dan lainnya) sebagai tiket terstruktur dengan status, prioritas, riwayat tindak lanjut, serta deteksi laporan ganda otomatis.

Dibangun untuk Project Akhir mata kuliah **Pemrograman Berbasis Kerangka Kerja**, Program Studi Informatika, **Universitas Bengkulu**.

---

## Fitur Utama

### 1. Pelapor (Mahasiswa / Dosen)
- Registrasi akun (otomatis berperan `pelapor`), login, dan logout melalui Laravel Breeze.
- Membuat laporan kerusakan fasilitas dan melihat daftar serta detail **laporan miliknya sendiri**.
- Mengedit atau membatalkan laporan sendiri **selama status masih `baru`**.
- Melihat riwayat tindak lanjut (`report_updates`) dan status penggabungan duplikat secara transparan.
- Mendapatkan **peringatan deteksi laporan ganda** saat mengisi form maupun sebelum laporan disimpan jika terdapat laporan aktif serupa dalam 7 hari terakhir (dengan pilihan **"Tetap kirim laporan"** atau **"Batal"**).

### 2. Petugas
- Melihat **dashboard ringkasan** jumlah laporan per status (`baru`, `diproses`, `selesai`, `ditolak`) serta antrean laporan terbaru.
- Melihat **semua laporan** dengan filter berdasarkan `status`, `prioritas`, `kategori`, dan `lokasi`, lengkap dengan paginasi.
- Memperbarui `status`, `prioritas`, dan menambahkan catatan tindak lanjut (otomatis tersimpan ke `report_updates`; status `selesai` dikunci agar tidak mundur).
- Menandai laporan sebagai **duplikat** dari laporan induk lain (otomatis mengubah status menjadi `ditolak` dengan catatan `"Digabung ke laporan #ID"`).
- Mengelola data master lokasi gedung dan ruangan (**CRUD `locations`** dengan kombinasi unik `building + room`).

### 3. Keamanan & Validasi
- Otorisasi sisi server berlapis menggunakan middleware `role` (`EnsureUserHasRole`) dan Laravel Policy (`ReportPolicy`, `LocationPolicy`).
- Validasi terpusat menggunakan **Form Request**, proteksi CSRF, proteksi *mass assignment* (`$fillable`), dan halaman error `403` / `404` kustom.

---

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+), arsitektur MVC + Service Class
- **Frontend**: Blade + Tailwind CSS + Alpine.js (via Laravel Breeze)
- **Database**: MySQL (dengan fallback SQLite untuk pengembangan lokal & testing)
- **Testing**: PHPUnit (`RefreshDatabase`)

---

## Instalasi Lokal

1. **Pasang dependensi PHP**:
   ```bash
   composer install
   ```

2. **Salin berkas environment dan atur konfigurasi**:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan koneksi database pada `.env` (MySQL `DB_DATABASE=sipefa`, atau aktifkan `DB_CONNECTION=sqlite` jika memakai SQLite), serta isi kata sandi seeder lokal pada variabel:
   ```env
   SIPEFA_SEED_PASSWORD=isi-kata-sandi-lokal-anda
   ```
   > Jangan pernah menuliskan kata sandi atau file `.env` ke dalam repository publik.

3. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

4. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate --seed
   ```

5. **Pasang dan build aset frontend**:
   ```bash
   npm install && npm run build
   ```

6. **Jalankan server lokal**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Demo (Data Sintetis)

Seeder (`UserSeeder`) membuat akun contoh non-pribadi berikut menggunakan kata sandi dari `SIPEFA_SEED_PASSWORD` di `.env` (jika `SIPEFA_SEED_PASSWORD` dikosongkan saat seeding, kata sandi acak sementara akan ditampilkan di output terminal):

| Peran | Email | Keterangan |
| --- | --- | --- |
| `petugas` | `petugas@example.test` | Akses penuh semua laporan, ubah status/duplikat, CRUD lokasi |
| `pelapor` | `pelapor1@example.test` | Pelapor demo 1 (membuat & memantau laporan milik sendiri) |
| `pelapor` | `pelapor2@example.test` | Pelapor demo 2 |
| `pelapor` | `pelapor3@example.test` | Pelapor demo 3 |

Data awal juga menyertakan **10 lokasi** di lingkungan Fakultas Teknik dan **18 laporan** lintas status/kategori/prioritas, termasuk 2 pasangan aktif yang berpotensi duplikat.

---

## Menjalankan Pengujian (PHPUnit)

Pengujian menggunakan `phpunit.xml` dengan SQLite in-memory (`:memory:`) dan trait `RefreshDatabase`:

```bash
php artisan test
```

Atau jalankan langsung dengan format ringkasan skenario:

```bash
vendor/phpunit/phpunit/phpunit --testdox
```

---

## Dokumentasi Tambahan

- [Diagram ERD (Mermaid)](docs/erd.md)
- [Diagram Arsitektur MVC (Mermaid)](docs/arsitektur.md)
- [Tabel Skenario & Hasil Pengujian](docs/pengujian.md)
