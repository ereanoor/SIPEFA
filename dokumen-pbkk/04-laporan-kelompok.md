# LAPORAN KELOMPOK PROJECT AKHIR
## Pemrograman Berbasis Kerangka Kerja (PBKK)

**Judul Aplikasi:** SIPEFA — Sistem Pelaporan Fasilitas Rusak di Gedung Fakultas Teknik Universitas Bengkulu  
**Program Studi:** Informatika, Fakultas Teknik, Universitas Bengkulu  
**Anggota Kelompok:**
1. **R. Noor Fikhri (`G1A024075`)** — Anggota 1: Backend, Basis Data & Pembuat Sistem
2. **Arya Pratama (`G1A024061`)** — Anggota 2: Frontend & Integrasi
3. **M. Arrfiqi Yoga Dinanti (`G1A024085`)** — Anggota 3: QA, Pengujian & Dokumentasi

---

## 1. Pendahuluan, Masalah, dan Dilema Awal

Tingginya intensitas penggunaan sarana dan prasarana di Gedung Fakultas Teknik Universitas Bengkulu—seperti proyektor, pendingin ruangan (AC), kelistrikan, jaringan, furnitur, hingga sanitasi—membuat fasilitas tersebut rentan mengalami kerusakan. Sebelum adanya sistem terpadu, aduan disampaikan secara lisan atau melalui pesan chat pribadi yang tidak terstruktur. Kondisi ini menimbulkan tiga masalah utama: (1) belum tersedianya sistem terpusat untuk melaporkan kerusakan fasilitas, (2) pelaporan manual rawan tercecer, duplikatif, dan lambat ditindaklanjuti, serta (3) belum adanya pemantauan status perbaikan dan rekapitulasi riwayat kerusakan secara digital.

**Dilema Awal & Refleksi Kritis (Tahap 1 & 2):**  
Pada awalnya, kelompok berasumsi bahwa masalah pelaporan cukup diselesaikan dengan sebuah formulir web sederhana (*Create–Read*) untuk mengirim keluhan, serta menganggap pencegahan laporan ganda cukup dilakukan oleh petugas secara manual saat membaca daftar aduan. Namun setelah menelaah alur kerja nyata di lapangan dan membandingkannya dengan kebutuhan Proposal Bab I, asumsi tersebut terbukti keliru:
- Tanpa **bukti foto** dan **lokasi terstandar**, teknisi sering kesulitan memverifikasi kerusakan sebelum turun ke lapangan.
- Tanpa **status bertahap** (`Menunggu Verifikasi`, `Diverifikasi`, `Diproses`, `Selesai`, `Ditolak`), pelapor terus menanyakan kepastian tindak lanjut lewat chat pribadi.
- Tanpa **deteksi laporan ganda otomatis** dan **notifikasi**, ruangan yang sama bisa dilaporkan berkali-kali oleh mahasiswa berbeda dan tiket mendesak lambat direspons.

---

## 2. Eksplorasi Kolaboratif: Alternatif Desain & Alasan Pilihan

Dalam merancang SIPEFA, kelompok membandingkan dua alternatif utama (rincian lengkap tersedia pada `02-arsitektur-erd-dan-desain.md`):

1. **Arsitektur Aplikasi:**
   - *Alternatif 1 (Dipilih):* **Monolith Laravel 11 MVC + Service Class + Blade & Alpine.js.** Seluruh routing, autentikasi (Breeze), validasi server (`FormRequest`), dan otorisasi (`Policy` & middleware `role`) berada pada satu repositori terpadu.
   - *Alternatif 2:* Backend REST API Laravel + Frontend SPA terpisah (React/Vue).
   - *Alasan Pilihan:* Dalam durasi proyek 10–14 hari, Alternatif 1 jauh lebih efisien, minim *overhead* sinkronisasi API/CORS/token, aman karena otorisasi langsung divalidasi di server, serta tetap interaktif menggunakan Alpine.js untuk pratinjau foto, pengecekan duplikat real-time, dan polling notifikasi.

2. **Mekanisme Deteksi Laporan Ganda:**
   - *Alternatif A (Dipilih):* **Kueri Deterministik** berbasis kesamaan `location_id + category` pada status aktif (`baru`, `diverifikasi`, `diproses`) dalam jendela 7 hari terakhir (`DuplicateReportDetector`).
   - *Alternatif B:* Pencocokan kemiripan teks (*fuzzy matching* pada judul/deskripsi).
   - *Alasan Pilihan:* Pada kasus fasilitas ruangan, dua pelapor sering mendeskripsikan masalah yang sama dengan kalimat berbeda (mis. "AC mati" vs "ruangan panas"). Kueri berbasis lokasi + kategori jauh lebih akurat, cepat melalui indeks komposit `reports_duplicate_lookup_idx`, dan mudah diuji secara otomatis.

---

## 3. Arsitektur Sistem, ERD, dan Keamanan

SIPEFA dibangun di atas **Laravel 11** dengan pola **MVC + Service + Policy + FormRequest**. Skema basis data terdiri dari **5 entitas berelasi** (`users`, `locations`, `reports`, `report_updates`, `notifications`), lengkap dengan relasi *foreign key*, indeks komposit, dan *self-referencing foreign key* `reports.duplicate_of`.

Keamanan dan kontrol akses diterapkan secara berlapis di sisi server:
- **Autentikasi:** Registrasi pengguna melalui Breeze dikunci ke peran `pelapor` (`User::ROLE_PELAPOR`), sedangkan akun `petugas` hanya dikelola oleh petugas terautentikasi.
- **Otorisasi Berlapis:** Middleware `EnsureUserHasRole` (`role:petugas`) dan Laravel Policy (`ReportPolicy`, `LocationPolicy`, `UserPolicy`) menjamin pelapor hanya dapat melihat, mengedit, atau membatalkan laporan miliknya sendiri selama status masih `baru` (*Menunggu Verifikasi*). Pelapor yang mengakses rute khusus petugas mendapat HTTP `403 Forbidden`.
- **Validasi & Integritas Data:** Seluruh input (termasuk bukti foto JPG/PNG/WEBP maks. 2 MB dan nomor telepon pada kanal kontak) divalidasi melalui `FormRequest`. Status laporan dikunci oleh `Report::canTransitionTo()` agar tidak mundur dari `selesai` atau `diverifikasi`.

---

## 4. Implementasi Sistem dan Kontribusi Inovasi Orisinal

Implementasi mencakup seluruh fitur inti sesuai Proposal Bab I serta kontribusi orisinal di luar CRUD standar:
1. **CRUD Multi-Entitas & Bukti Foto:** Pengelolaan `reports` (dengan upload/ganti/hapus bukti foto ke `storage/public`), master `locations` (kombinasi unik gedung + ruangan), dan `users` oleh petugas.
2. **Alur Status Bertahap & Jejak Kronologis (`report_updates`):** `Menunggu Verifikasi` (`baru`) -> `Diverifikasi` (`diverifikasi`) -> `Diproses` (`diproses`) -> `Selesai` (`selesai`) / `Ditolak` (`ditolak`).
3. **Deteksi Laporan Ganda Otomatis & Penggabungan Tiket (Inovasi 1):** Pengecekan real-time via JSON (`GET /reports/check-duplicates`) dan konfirmasi server-side saat submit, serta penggabungan laporan ganda oleh petugas ke tiket induk (`"Digabung ke laporan #ID"`).
4. **Pusat Notifikasi Petugas & Kanal Hubungi Petugas (Inovasi 2):** Notifikasi database + polling 20 detik di header petugas untuk setiap laporan baru maupun permintaan kontak pelapor via **Chat** atau **Telepon**.
5. **Rekapitulasi Kerusakan & Ekspor CSV/Cetak (Inovasi 3):** Halaman rekapitulasi terfilter berdasarkan rentang tanggal, lokasi, kategori, dan status lengkap dengan agregasi per lokasi/kategori, fitur cetak PDF, dan unduh file CSV UTF-8.

---

## 5. Hasil Pengujian Teknis dan Uji Pengguna

1. **Pengujian Otomatis (PHPUnit):**  
   Seluruh pengujian dijalankan pada SQLite in-memory dengan `RefreshDatabase` melalui `vendor/phpunit/phpunit/phpunit --testdox` dan menghasilkan **55 pengujian lulus (100%) dengan 254 assertions** mencakup `ReportWorkflowTest` (11 test), `DuplicateReportDetectionTest` (4 test), `PetugasNotificationTest` (5 test), `RecapitulationTest` (2 test), `LocationManagementTest` (3 test), `UserManagementTest` (5 test), serta pengujian autentikasi dan profil Laravel Breeze (23 test) dan pengujian dasar (2 test).
2. **Uji Calon Pengguna, Pengukuran Efektivitas & Revisi:**  
   Simulasi bersama 2 calon pengguna menunjukkan kenaikan tingkat keberhasilan tugas terstruktur dari **50% (manual)** menjadi **100% (SIPEFA)** dan percepatan waktu satu siklus pelaporan–verifikasi–rekap sekitar **4 kali lebih cepat** (rincian lengkap dan keterbatasan pada `03-pengujian-dan-efektivitas.md`). Berdasarkan masukan uji coba, dilakukan revisi penambahan upload bukti foto, status `Diverifikasi` & `Menunggu Verifikasi`, serta modul Rekapitulasi/Ekspor CSV.

---

## 6. Dokumentasi Penggunaan AI Generatif & Verifikasi

Selama pengembangan, AI generatif digunakan secara terbatas sebagai asisten pendukung untuk penyusunan kerangka awal *boilerplate* Laravel, penulisan variasi skenario test PHPUnit, penyelarasan utilitas kelas Tailwind CSS, dan penyuntingan dokumentasi. Seluruh logika bisnis kritis—termasuk skema migrasi MySQL/SQLite, `ReportPolicy`, aturan transisi status, `DuplicateReportDetector`, manajemen file bukti foto, serta alur notifikasi dan rekapitulasi—diperiksa baris demi baris, diuji langsung di server lokal dengan MySQL, dan diverifikasi ulang menggunakan 55 skenario otomatis PHPUnit. Lisensi dependensi pihak ketiga mengikuti lisensi open-source MIT (Laravel Framework, Laravel Breeze, Tailwind CSS, Alpine.js).

---

## 7. Kesimpulan dan Referensi

SIPEFA berhasil mentransformasi proses pelaporan kerusakan fasilitas manual di Gedung Fakultas Teknik Universitas Bengkulu menjadi layanan web terstruktur berbasis Laravel 11 MVC yang aman, teruji otomatis, bebas dari duplikasi berulang, serta menyediakan rekapitulasi digital bagi pengelola.

**Referensi:**
1. Anderson, L. W., & Krathwohl, D. R. (Eds.). (2001). *A Taxonomy for Learning, Teaching, and Assessing: A Revision of Bloom's Taxonomy of Educational Objectives*. Longman.
2. Mezirow, J. (1991). *Transformative Dimensions of Adult Learning*. Jossey-Bass.
3. Laravel Documentation (v11.x). *Architecture Concepts, Eloquent ORM, Authorization, Notifications, and Testing*. https://laravel.com/docs/11.x
4. Universitas Bengkulu. *Panduan Project Akhir Pemrograman Berbasis Kerangka Kerja — Program Studi Informatika*.
