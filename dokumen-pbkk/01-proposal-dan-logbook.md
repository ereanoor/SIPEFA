# Lampiran A — Proposal 1 Halaman, Jadwal, dan Logbook Kontribusi

**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Program Studi:** Informatika, Fakultas Teknik, Universitas Bengkulu  
**Judul Project:** SIPEFA — Sistem Pelaporan Fasilitas Rusak di Gedung Fakultas Teknik  
**Kelompok 11 (3 Mahasiswa):**
1. **R. Noor Fikhri** (`G1A024075`) — Anggota 1: Backend, Basis Data & Pembuat Sistem
2. **Arya Pratama** (`G1A024061`) — Anggota 2: Frontend & Integrasi
3. **M. Arrfiqi Yoga Dinanti** (`G1A024085`) — Anggota 3: QA, Pengujian & Dokumentasi

---

## 1. Lembar Proposal 1 Halaman (Lampiran A)

| Komponen Proposal | Isian Kelompok |
| --- | --- |
| **Masalah, pengguna, dan solusi saat ini** | Kerusakan fasilitas di Gedung Fakultas Teknik Universitas Bengkulu (proyektor, AC, listrik, jaringan, furnitur, sanitasi) selama ini dilaporkan secara manual/lisan atau lewat pesan chat yang tidak terpusat. Akibatnya laporan sering tercecer, terjadi duplikasi aduan untuk objek yang sama, sulit dipantau progresnya, dan belum ada rekapitulasi riwayat perbaikan. Pengguna terdiri dari **civitas akademika/pelapor** (mahasiswa & dosen) serta **pengelola/petugas sarana prasarana**. |
| **Asumsi awal dan bukti yang dibutuhkan** | **Asumsi awal:** (1) Pelapor menganggap cukup mengirim deskripsi teks sekali lewat chat agar teknisi langsung memperbaiki; (2) Petugas mampu mengingat seluruh laporan tanpa riwayat terstruktur; (3) Duplikasi hanya dicegah lewat pengecekan manual petugas. **Bukti yang dibutuhkan:** Observasi alur pengaduan manual dan uji simulasi untuk membuktikan bahwa tanpa tiket terpusat, bukti foto, status bertahap, serta deteksi laporan ganda otomatis, laporan tetap berulang dan lambat diverifikasi. |
| **Kebutuhan, alur utama, dan framework** | **Kebutuhan inti:** Manajemen pengguna 2 peran (`pelapor`, `petugas`), CRUD `locations` (gedung & ruangan), CRUD `reports` dengan bukti foto, riwayat tindak lanjut (`report_updates`), notifikasi petugas & kanal hubungi petugas, serta rekapitulasi & ekspor CSV. **Alur utama:** Pelapor memilih lokasi/kategori (sistem mengecek duplikat aktif 7 hari) & mengunggah foto -> tiket berstatus `Menunggu Verifikasi` -> petugas memverifikasi (`Diverifikasi`), memproses (`Diproses`), lalu menyelesaikan (`Selesai`) atau menggabung duplikat (`Ditolak`). **Framework:** **Laravel 11** (arsitektur MVC + Service + Policy + FormRequest, Breeze + Tailwind CSS + Alpine.js, MySQL/SQLite). |
| **Dua alternatif desain dan pilihan awal** | **Alternatif 1 (Dipilih):** Aplikasi monolith **Laravel 11 MVC + Service Class (`DuplicateReportDetector`) + Blade & Alpine.js**, dengan deteksi duplikat deterministik berbasis `location_id + category` pada status aktif dalam jendela 7 hari. **Alternatif 2:** Backend REST API terpisah + SPA React/Vue dengan pencocokan duplikat berbasis kemiripan teks (*fuzzy matching*). **Alasan pemilihan awal:** Alternatif 1 jauh lebih cepat dibangun dalam durasi 10–14 hari, menjaga validasi & otorisasi terpusat di server (Policy & FormRequest), dan menghasilkan deteksi duplikat yang konsisten serta mudah diuji otomatis. |
| **Kontribusi inovasi dan ukuran efektivitas** | **Inovasi di luar CRUD standar:** (1) **Deteksi Laporan Ganda Otomatis** real-time (JSON) dan server-side saat submit + fitur penggabungan tiket duplikat ke tiket induk oleh petugas; (2) **Pusat Notifikasi Petugas** terintegrasi dengan kanal **Hubungi Petugas** (Chat & Telepon); (3) **Rekapitulasi & Ekspor CSV** per lokasi/kategori/periode. **Ukuran efektivitas:** Tingkat keberhasilan tugas (*task completion rate*), waktu pencatatan & penelusuran status, jumlah langkah, serta penurunan duplikasi laporan sebelum vs sesudah memakai SIPEFA. |

---

## 2. Pembagian Peran Anggota

| Anggota | Nama & NPM | Peran Utama | Tanggung Jawab Konkret |
| --- | --- | --- | --- |
| **Anggota 1** | **R. Noor Fikhri (`G1A024075`)** | Backend, Basis Data & Pembuat Sistem | Merancang arsitektur MVC + Service, skema migrasi 5 tabel & relasi, seeder data sintetis, otentikasi/otorisasi (`EnsureUserHasRole`, `ReportPolicy`, `LocationPolicy`, `UserPolicy`), `DuplicateReportDetector`, sistem notifikasi & hubungi petugas, fitur bukti foto, serta modul rekapitulasi/ekspor CSV. |
| **Anggota 2** | **Arya Pratama (`G1A024061`)** | Frontend & Integrasi | Menyelaraskan desain antarmuka Blade + Tailwind CSS + Alpine.js bernuansa biru navy & emas Universitas Bengkulu, layout sidebar dashboard responsif, integrasi dropdown AJAX deteksi duplikat & notifikasi petugas, pratinjau upload foto, dan penyajian visual beranda. |
| **Anggota 3** | **M. Arrfiqi Yoga Dinanti (`G1A024085`)** | QA, Pengujian & Dokumentasi | Menyusun skenario uji (normal, validasi, akses 403, kasus batas), menjalankan & memverifikasi test suite PHPUnit (`RefreshDatabase`), melakukan simulasi uji pengguna sebelum-sesudah, merumuskan temuan revisi, serta menyusun laporan kelompok dan materi presentasi. |

---

## 3. Jadwal Pelaksanaan (14 Hari) & Logbook Kontribusi

| Hari | Nama / NPM | Aktivitas dan Hasil | Bukti / Tautan |
| --- | --- | --- | --- |
| **1–2** | R. Noor Fikhri (`G1A024075`), Arya Pratama (`G1A024061`), M. Arrfiqi Yoga Dinanti (`G1A024085`) | Identifikasi masalah pelaporan manual di Fakultas Teknik UNIB, kritik asumsi awal, perumusan Proposal Bab I, serta perbandingan dua alternatif desain arsitektur dan mekanisme deteksi duplikat. | Proposal Bab I & `dokumen-pbkk/01-proposal-dan-logbook.md` |
| **3–4** | R. Noor Fikhri (`G1A024075`) | Setup proyek Laravel 11 + Breeze, desain ERD 5 entitas berelasi (`users`, `locations`, `reports`, `report_updates`, `notifications`), pembuatan seluruh file migrasi, model, factory, dan seeder data sintetis. | `database/migrations/`, `app/Models/` |
| **5–7** | R. Noor Fikhri (`G1A024075`) & Arya Pratama (`G1A024061`) | Implementasi fungsi inti: autentikasi, middleware `role`, Policy otorisasi, FormRequest validasi, CRUD laporan & lokasi, `DuplicateReportDetector` (JSON real-time + peringatan server-side + penggabungan duplikat), serta tampilan Blade + Alpine.js. | `app/Services/DuplicateReportDetector.php`, `app/Policies/`, `app/Http/Controllers/ReportController.php` |
| **8–9** | R. Noor Fikhri (`G1A024075`) & Arya Pratama (`G1A024061`) | Penambahan fitur manajemen akun petugas (`UserController`), pusat notifikasi petugas + kanal Hubungi Petugas (chat & telepon), serta pembaruan UI dashboard modern dengan branding UNIB. | `app/Http/Controllers/UserController.php`, `NotificationController.php`, `ContactPetugasController.php`, `resources/views/dashboard.blade.php` |
| **10** | M. Arrfiqi Yoga Dinanti (`G1A024085`) & R. Noor Fikhri (`G1A024075`) | Pengujian teknis menyeluruh menggunakan PHPUnit (`RefreshDatabase` pada SQLite in-memory) mencakup alur utama, otorisasi 403, validasi, deteksi duplikat, notifikasi, dan manajemen akun. | `tests/Feature/*` |
| **11–12** | M. Arrfiqi Yoga Dinanti (`G1A024085`) & Arya Pratama (`G1A024061`) | Simulasi uji calon pengguna (peran pelapor & petugas) dan pengukuran efektivitas (keberhasilan tugas, waktu, langkah, error duplikasi) untuk membandingkan alur manual vs SIPEFA. | `dokumen-pbkk/03-pengujian-dan-efektivitas.md` |
| **13** | R. Noor Fikhri (`G1A024075`), Arya Pratama (`G1A024061`), M. Arrfiqi Yoga Dinanti (`G1A024085`) | Revisi pasca-temuan & penyelarasan Proposal Bab I: penambahan upload **bukti foto kerusakan**, status **`Menunggu Verifikasi` & `Diverifikasi`**, modul **Rekapitulasi & Ekspor CSV**, tampilan tim kelompok, dan finalisasi dokumentasi PBKK. | `database/migrations/2026_01_01_000005_*`, `RecapitulationController.php`, `dokumen-pbkk/*` |
| **14** | Seluruh Anggota | Verifikasi akhir seluruh test PHPUnit, build Vite produksi, sinkronisasi repository Git, dan persiapan demo serta tanya jawab individu. | `dokumen-pbkk/06-materi-presentasi-8-slide.md` |
