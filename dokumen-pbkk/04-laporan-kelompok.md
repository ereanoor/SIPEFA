<p align="center">
  <img src="images/logo-unib.png" alt="Logo Universitas Bengkulu" width="72" />
</p>

<h4 align="center">PROGRAM STUDI INFORMATIKA • FAKULTAS TEKNIK • UNIVERSITAS BENGKULU</h4>
<h1 align="center">LAPORAN PROJECT AKHIR PEMROGRAMAN BERBASIS KERANGKA KERJA</h1>
<h2 align="center">SIPEFA — Sistem Pelaporan Fasilitas Rusak di Gedung Fakultas Teknik</h2>
<p align="center"><em>Transformative Framework Development: From User Needs to Working Applications</em><br/><strong>SEMESTER VII • 2026</strong></p>

---

## Identitas Proyek & Anggota Kelompok

| Komponen | Keterangan |
| --- | --- |
| **Judul Proyek** | Sistem Pelaporan Fasilitas Rusak di Gedung Fakultas Teknik (**SIPEFA**) |
| **Tema / Bidang** | Kampus — Digitalisasi Pengaduan, Verifikasi, dan Pemeliharaan Fasilitas Fakultas |
| **Semester / Kelompok** | Semester VII / Kelompok 11 (3 Mahasiswa) |
| **Tautan Repository** | `https://github.com/ereanoor/SIPEFA.git` |
| **Durasi Pengerjaan** | 14 Hari Kerja (Project-Based Learning + Transformative Learning, C6-Creating) |
| **Prototipe Lokal** | Aplikasi web berbasis **Laravel 11 MVC** (`http://127.0.0.1:8000`) |

### Daftar Anggota Kelompok

| No | Nama Lengkap | NPM | Peran Utama |
| :---: | --- | --- | --- |
| 1 | **Arya Pratama** | `G1A024061` | **Frontend & Integrasi** (Antarmuka Blade, Tailwind CSS, Alpine.js, Branding UNIB, Dashboard & Form Interaktif) |
| 2 | **R. Noor Fikhri** | `G1A024075` | **Backend, Basis Data & Pembuat Sistem** (Arsitektur MVC, Migrasi 5 Entitas, Policy Keamanan, Deteksi Duplikat, Notifikasi, Foto & Rekapitulasi) |
| 3 | **M. Arrfiqi Yoga Dinanti** | `G1A024085` | **QA, Pengujian & Dokumentasi** (14 Skenario Uji, 55 Test Otomatis PHPUnit, Simulasi Uji Pengguna, Evaluasi Efektivitas & Dokumentasi) |

---

## A. MASALAH, KRITIK ASUMSI AWAL, DAN ALTERNATIF DESAIN

### 1.1 Latar Belakang Masalah & Kritik Asumsi Awal
Tingginya intensitas penggunaan sarana dan prasarana di Gedung Fakultas Teknik Universitas Bengkulu—seperti proyektor, AC, instalasi listrik, jaringan internet, furnitur, dan sanitasi—membuat fasilitas rentan mengalami kerusakan. Sebelumnya, aduan disampaikan secara manual/lisan atau melalui chat pribadi sehingga laporan rentan tercecer, terjadi duplikasi untuk kerusakan ruang yang sama, tidak disertai bukti foto, dan tidak memiliki pemantauan status maupun rekapitulasi digital.

Pada tahap awal (*Dilema Awal*), kelompok mengasumsikan bahwa masalah tersebut cukup diatasi dengan formulir CRUD teks biasa, sedangkan duplikasi dapat dicegah secara manual oleh petugas. Namun hasil telaah alur nyata (*Refleksi Kritis*) membuktikan sebaliknya: tanpa **bukti foto**, **status bertahap**, **deteksi laporan ganda otomatis**, **notifikasi**, dan **rekapitulasi terstruktur**, petugas tetap kewalahan memverifikasi laporan dan pelapor terus bertanya ulang tanpa kepastian tindak lanjut.

### 1.2 Alternatif Arsitektur dan Mekanisme Deteksi Duplikat
Perancangan SIPEFA membandingkan dua kandidat arsitektur dan dua pendekatan deteksi laporan ganda:

**Tabel 1. Perbandingan Dua Alternatif Rancangan Arsitektur**

| Kriteria | Alternatif A (Dipilih): Laravel 11 Monolith MVC + Service + Blade & Alpine.js | Alternatif B: Backend REST API Laravel + Frontend SPA (React/Vue) |
| --- | --- | --- |
| **Kecepatan & Efisiensi** | Pengembangan cepat dalam 10–14 hari karena routing, validasi, Blade view, dan CSRF terintegrasi dalam satu basis kode. | Membutuhkan dua proyek terpisah, manajemen CORS, token API, serta duplikasi skema validasi. |
| **Keamanan Otorisasi** | Middleware dan `Policy` Laravel memeriksa setiap aksi langsung di server. | Membutuhkan konfigurasi autentikasi API (Sanctum/JWT) tambahan di client dan server. |
| **Interaktivitas UI** | Tetap interaktif via **Alpine.js** (deteksi duplikat real-time, polling notifikasi 20 detik, pratinjau foto). | Interaktif, namun kompleksitas build berlebihan untuk kebutuhan internal fakultas. |

**Tabel 2. Perbandingan Dua Alternatif Deteksi Laporan Ganda (Inovasi Orisinal)**

| Kriteria | Alternatif 1 (Dipilih): Kueri Deterministik (`location_id + category + ACTIVE_STATUSES + 7 hari`) | Alternatif 2: Pencocokan Kemiripan Teks (*Fuzzy / Levenshtein*) |
| --- | --- | --- |
| **Akurasi Kontekstual** | Tepat untuk konteks fasilitas ruangan walaupun pelapor memakai istilah berbeda (mis. "AC mati" vs "ruangan panas"). | Rawan gagal mendeteksi (*false negative*) bila kata kunci berbeda, atau salah mendeteksi ruangan lain. |
| **Performa & Uji Otomatis** | Cepat melalui indeks komposit `reports_duplicate_lookup_idx` dan portabel di MySQL maupun SQLite `:memory:`. | Bergantung pada ambang kemiripan string yang sulit dikalibrasi secara deterministik. |

### 1.3 Alternatif Rancangan Interaksi
Pada antarmuka pelapor, rancangan **A (hanya input teks dan tabel status statis)** dibandingkan dengan rancangan **B (peringatan duplikat real-time + unggah bukti foto dengan pratinjau + kanal Hubungi Petugas + rekapitulasi CSV)**. Rancangan **B** dipilih karena memberikan konteks keputusan instan sebelum laporan ganda tersimpan dan mempercepat verifikasi visual oleh teknisi.

---

## B. ALUR BISNIS, ARSITEKTUR SISTEM, DAN BASIS DATA

### 2.1 Penjelasan Alur Bisnis Utama SIPEFA
Alur bisnis SIPEFA mendigitalisasi keseluruhan siklus penanganan kerusakan fasilitas dari sejak keluhan muncul hingga rekapitulasi evaluasi pengelola:

```mermaid
flowchart TD
    P1["1. Pelapor Login / Registrasi (Peran otomatis: pelapor)"] --> P2["2. Isi Form Laporan: Lokasi, Kategori, Prioritas, Deskripsi & Bukti Foto"]
    P2 --> P3{"3. Deteksi Laporan Ganda Otomatis (Lokasi + Kategori + Status Aktif <= 7 Hari)"}
    P3 -- "Ada Tiket Serupa" --> P4{"Keputusan Pelapor"}
    P4 -- "Batal" --> P5["Pelapor Memantau Tiket yang Sudah Ada"]
    P4 -- "Tetap Kirim (force_submit)" --> P6["4. Tiket Tersimpan: Status 'Menunggu Verifikasi' + Catatan Awal di report_updates"]
    P3 -- "Tidak Ada Duplikat" --> P6
    P6 --> P7["5. Notifikasi Otomatis Terkirim ke Lonceng Petugas"]
    P2 -. "Jika Mendesak" .-> H1["Kanal Hubungi Petugas (Chat / Permintaan Telepon) -> Masuk Notifikasi Petugas"]
    P7 --> T1["6. Petugas Memeriksa Tiket & Bukti Foto"]
    T1 --> T2{"Keputusan Verifikasi Petugas"}
    T2 -- "Laporan Ganda" --> T3["Gabungkan ke Tiket Induk -> Status Otomatis 'Ditolak' + Catatan 'Digabung ke laporan #ID'"]
    T2 -- "Tidak Valid" --> T4["Status 'Ditolak' + Alasan di report_updates"]
    T2 -- "Valid" --> T5["7. Status 'Diverifikasi' -> 'Diproses' (Perbaikan Teknisi) -> 'Selesai'"]
    T5 --> R1["8. Rekapitulasi Kerusakan Per Lokasi/Kategori & Ekspor CSV/PDF"]
```

**Penjelasan Tahapan Alur Bisnis:**
1. **Registrasi & Kontrol Peran:** Mahasiswa atau dosen yang mendaftar mandiri otomatis diberi peran `pelapor`, sedangkan akun `petugas` dikelola melalui menu **Manajemen Akun** oleh petugas yang berwenang.
2. **Pembuatan Tiket & Pencegahan Duplikasi:** Pelapor memilih gedung/ruangan terstandar, kategori kerusakan (`listrik`, `ac`, `proyektor`, `furnitur`, `air`, `jaringan`, `lainnya`), prioritas (`rendah`, `sedang`, `tinggi`), deskripsi, serta opsional **bukti foto** (maks. 2 MB). Saat lokasi dan kategori dipilih, sistem otomatis memanggil `DuplicateReportDetector` untuk mengecek tiket aktif dalam 7 hari terakhir dan menampilkan peringatan apabila ditemukan laporan serupa.
3. **Eskalasi Cepat (Notifikasi & Hubungi Petugas):** Begitu tiket dikirim, sistem mencatat riwayat pertama di `report_updates` dengan status **Menunggu Verifikasi** (`baru`) dan mengirim `NewReportSubmittedNotification` ke seluruh petugas. Untuk kondisi mendesak, pelapor dapat menggunakan fitur **Hubungi Petugas** (via Chat atau Permintaan Telepon) yang juga langsung masuk ke panel notifikasi petugas.
4. **Verifikasi, Penanganan Bertahap & Aturan Bisnis Status:**
   - Selama status masih **Menunggu Verifikasi** (`baru`), pelapor masih diizinkan mengedit detail/foto atau membatalkan laporannya sendiri.
   - Petugas memverifikasi laporan dan mengubah status secara bertahap: **Menunggu Verifikasi** -> **Diverifikasi** -> **Diproses** -> **Selesai** (atau **Ditolak**).
   - **Kunci Transisi Status:** Aturan bisnis di `Report::canTransitionTo()` mencegah status mundur dari `Selesai`, melarang status `Diproses` mundur ke `Menunggu Verifikasi`/`Diverifikasi`, dan melarang `Diverifikasi` mundur ke `Menunggu Verifikasi`.
5. **Penggabungan Laporan Duplikat:** Jika dua tiket terlanjur masuk untuk kerusakan yang sama, petugas dapat menandai tiket kedua sebagai duplikat dari tiket induk sehingga statusnya otomatis berubah menjadi `Ditolak`, relasi `duplicate_of` terisi, dan riwayat tercatat dengan format `"Digabung ke laporan #ID"`.
6. **Rekapitulasi & Pelaporan Pengelola:** Seluruh tiket yang telah ditangani dapat diringkas pada halaman **Rekapitulasi** berdasarkan rentang tanggal, lokasi, kategori, dan status, lalu dicetak (PDF) atau diunduh sebagai file **CSV UTF-8** sebagai bahan evaluasi pemeliharaan fakultas.

### 2.2 Arsitektur MVC & Skema Basis Data (5 Entitas Berelasi)
Sistem memisahkan tanggung jawab menjadi *Middleware* (`EnsureUserHasRole`), *FormRequest* (validasi input dan unggahan foto), *Policy* (`ReportPolicy`, `LocationPolicy`, `UserPolicy`), *Controller*, *Service* (`DuplicateReportDetector`), dan *Model Eloquent* untuk **5 entitas berelasi**:
1. `users` (`id`, `name`, `email` unik, `role`: `pelapor|petugas`, `password`)
2. `locations` (`id`, `building`, `room` dengan kunci unik komposit `building + room`)
3. `reports` (`id`, `user_id` FK, `location_id` FK *restrict on delete*, `title`, `description`, `photo_path`, `category`, `priority`, `status`, `duplicate_of` *self-referencing FK*)
4. `report_updates` (`id`, `report_id` FK, `user_id` FK, `status`, `note`)
5. `notifications` (`id` UUID, `notifiable`, `data` JSON, `read_at`)

**Tabel 3. Ringkasan Data Awal (Seeder Sintetis Non-Pribadi)**

| Entitas | Jumlah Data | Rincian |
| --- | :---: | --- |
| `users` | 4 akun demo | 1 akun `petugas` (`petugas@example.test`) dan 3 akun `pelapor` (`pelapor1..3@example.test`) |
| `locations` | 10 lokasi | Ruang kuliah, Koridor Lantai 2, Lab Pemrograman 1, Lab Jaringan, Lab Basis Data, Ruang Seminar, Toilet Lantai 1 |
| `reports` | 18 laporan | Lintas 7 kategori & 5 status, mencakup 2 pasangan aktif berpotensi duplikat dan 1 contoh tiket digabung |

---

## C. IMPLEMENTASI DAN PENGUJIAN TEKNIS

### 3.1 Keamanan Sisi Server & Pengujian Otomatis (PHPUnit)
Seluruh alur bisnis diuji secara otomatis menggunakan **PHPUnit 11.5.58** dengan konfigurasi SQLite `:memory:` dan trait `RefreshDatabase` (perintah `vendor/phpunit/phpunit/phpunit --testdox`) serta **14 skenario uji terstruktur** (normal, input tidak valid, otorisasi 403/login, dan kasus batas).

**Tabel 4. Ringkasan Hasil Pengujian Otomatis PHPUnit**

| Kelompok Pengujian (`tests/Feature/*`) | Jumlah Test | Cakupan Verifikasi | Hasil |
| --- | :---: | --- | :---: |
| `ReportWorkflowTest` | 11 | Buat tiket + status awal, transisi `diverifikasi`/`diproses`, kunci mundur `selesai`/`diverifikasi`, validasi input, 403 lintas peran & pelapor lain, edit/batal saat `baru`, upload/ganti/hapus foto | **Lulus (100%)** |
| `DuplicateReportDetectionTest` | 4 | Endpoint JSON real-time, blokir konfirmasi submit 7 hari, `force_submit`, pengecualian >7 hari / `selesai`, gabung duplikat oleh petugas | **Lulus (100%)** |
| `PetugasNotificationTest` | 5 | Notifikasi laporan baru, kanal chat, validasi nomor telepon wajib, proteksi 403 pelapor, baca & tandai semua notifikasi | **Lulus (100%)** |
| `RecapitulationTest` | 2 | Larangan 403 untuk pelapor dan unduh CSV terfilter untuk petugas | **Lulus (100%)** |
| `LocationManagementTest` & `UserManagementTest` | 8 | CRUD lokasi & akun, kunci kombinasi gedung-ruangan & email unik, larangan hapus data berelasi / hapus diri sendiri | **Lulus (100%)** |
| Auth, Profile & Example (`Breeze` + `Unit`) | 25 | Registrasi terkunci `pelapor`, login, logout, verifikasi email, reset password, pembaruan profil | **Lulus (100%)** |
| **Total Keseluruhan** | **55 Test (254 Assertions)** | **Seluruh skenario normal, validasi, otorisasi, dan kasus batas** | **OK (100% Lulus)** |

---

## D. PROTOTIPE DAN TAMPILAN ANTARMUKA SISTEM

Prototipe aplikasi dibangun dengan Laravel 11, Tailwind CSS, dan Alpine.js menggunakan palet warna institusi Universitas Bengkulu (Biru Navy `#0b234d`, Emas `amber-400`, dan latar `#f4f6fa`). Berikut dokumentasi tampilan aplikasi yang berjalan secara lokal:

### 1. Halaman Beranda Portal SIPEFA
![Halaman Beranda Portal SIPEFA](images/01-beranda-sipefa.jpg)  
*Gambar 1. Halaman beranda SIPEFA menampilkan identitas Universitas Bengkulu, ringkasan alur status tiket (`Menunggu Verifikasi`, `Diverifikasi`, `Diproses`, `Selesai`), fungsi layanan, dan daftar tim pengembang.*

### 2. Dashboard Analitik (Pelapor & Petugas)
![Dashboard Pelapor SIPEFA](images/02-dashboard-pelapor.jpg)  
*Gambar 2a. Dashboard Pelapor menampilkan ringkasan tiket milik pelapor sendiri, tren 7 hari, prioritas tinggi, dan kategori kerusakan.*

![Dashboard Petugas SIPEFA](images/03-dashboard-petugas.jpg)  
*Gambar 2b. Dashboard Petugas menampilkan agregasi seluruh laporan fakultas, grafik tren harian, persentase penyelesaian, serta akses cepat pengelolaan lokasi dan laporan.*

### 3. Alur Pelaporan, Deteksi Duplikat & Kanal Hubungi Petugas
![Form Buat Laporan Fasilitas Rusak](images/04-form-buat-laporan.png)  
*Gambar 3a. Formulir Buat Laporan lengkap dengan pengecekan otomatis laporan serupa 7 hari terakhir dan unggahan bukti foto kerusakan.*

![Daftar Laporan Saya Pelapor](images/05-daftar-laporan-pelapor.png)  
*Gambar 3b. Halaman Daftar Laporan Saya bagi pelapor dengan filter pencarian, badge status `Menunggu Verifikasi`, dan tombol Edit/Detail.*

![Halaman Hubungi Petugas Sarpras](images/06-hubungi-petugas.jpg)  
*Gambar 3c. Fitur Hubungi Petugas yang menyediakan kanal Chat/Pesan Cepat dan Permintaan Telepon terhubung ke notifikasi petugas.*

### 4. Pusat Notifikasi, Pengelolaan Data Master & Rekapitulasi Petugas
![Pusat Notifikasi Petugas](images/07-notifikasi-petugas.png)  
*Gambar 4a. Pusat Notifikasi Petugas untuk memantau laporan baru, chat masuk, dan permintaan telepon secara terpisah dengan filter status baca.*

![Daftar Semua Laporan Petugas](images/08-semua-laporan-petugas.png)  
*Gambar 4b. Daftar Semua Laporan bagi Petugas dilengkapi filter kata kunci, status, prioritas, kategori, lokasi, serta pintasan Rekapitulasi & CSV.*

![Data Lokasi Fasilitas](images/09-data-lokasi.png)  
*Gambar 4c. Halaman Data Lokasi Fasilitas (CRUD `locations`) beserta indikator jumlah tiket per ruangan.*

![Manajemen Akun Pengguna](images/10-manajemen-akun.jpg)  
*Gambar 4d. Halaman Manajemen Akun Pengguna (CRUD `users`) untuk mengelola akun `petugas` dan `pelapor`.*

![Rekapitulasi Data Kerusakan Fasilitas](images/11-rekapitulasi-csv.png)  
*Gambar 4e. Halaman Rekapitulasi Data Kerusakan dengan filter periode, ringkasan per lokasi & kategori, cetak PDF, serta tombol Unduh Rekap CSV.*

---

## E. EFEKTIVITAS (SEBELUM VS SESUDAH)

Evaluasi efektivitas dilakukan melalui simulasi perbandingan antara **proses manual (chat/lisan)** (*sebelum*) dan **penggunaan SIPEFA** (*sesudah*) oleh 2 peserta simulasi pada 4 tugas inti (mengirim aduan berfoto, mengecek duplikasi, melacak riwayat status, dan menyusun rekap kerusakan):

**Tabel 5. Rekap Hasil Evaluasi Efektivitas (Simulasi `n = 2` Peserta, 4 Tugas Inti)**

| Indikator Efektivitas | Sebelum (Manual Chat / Lisan) | Sesudah (Menggunakan SIPEFA) | Perubahan |
| --- | --- | --- | --- |
| **Tingkat Keberhasilan Tugas (*Task Completion Rate*)** | **2 / 4 tugas tuntas terstruktur (50%)** | **4 / 4 tugas tuntas terstruktur (100%)** | **+50% keberhasilan terstruktur** |
| **Rata-rata Waktu 1 Siklus (Lapor + Cek Duplikat + Rekap)** | **4–6 menit** | **45–75 detik** | **~4x lebih cepat** |
| **Jumlah Langkah & Pencegahan Duplikasi** | 6–8 langkah lintas chat; duplikasi tidak terdeteksi | 3–4 langkah dalam 1 portal; peringatan duplikat muncul otomatis < 1 detik | **Risiko duplikasi tertahan sejak input** |

---

## F. REVISI SISTEM

### 6.1 Revisi yang Telah Diterapkan Berdasarkan Temuan Uji
**Tabel 6. Daftar Temuan Uji Pengguna dan Revisi Sistem SIPEFA**

| Temuan / Masalah Awal | Revisi yang Diterapkan | Bukti Perubahan |
| --- | --- | --- |
| Laporan hanya berupa teks sehingga petugas sulit melihat kondisi fisik kerusakan di ruangan. | Menambahkan fitur **upload bukti foto kerusakan** (`JPG/PNG/WEBP` maks. 2 MB), pratinjau Alpine.js, dan manajemen hapus/ganti foto. | Migrasi `000005`, `BaseReportRequest`, `ReportController`, `reports/_form` & `show` |
| Siklus status awal (`Baru -> Diproses`) belum mencerminkan tahapan verifikasi sesuai Proposal Bab I. | Menyelaraskan label `Menunggu Verifikasi` dan menambahkan status **`Diverifikasi`** beserta penguncian mundur status. | `Report.php`, `status-badge.blade.php`, `ReportWorkflowTest.php` |
| Petugas membutuhkan rekap riwayat kerusakan siap unduh, manajemen akun, dan peringatan aduan mendesak. | Membangun modul **Rekapitulasi & Ekspor CSV/PDF**, **Manajemen Akun**, serta **Pusat Notifikasi & Hubungi Petugas**. | `RecapitulationController.php`, `UserController.php`, `NotificationController.php`, `ContactPetugasController.php` |

### 6.2 Rencana Pengembangan Lanjutan (Di Luar Batasan Saat Ini)
- Integrasi notifikasi eksternal melalui email SMTP atau gateway WhatsApp resmi fakultas.
- Penambahan log audit ekspor dan integrasi kode aset/inventaris BMN universitas apabila sistem diperluas ke tingkat universitas.

---

## G. KETERBATASAN DAN PENGGUNAAN AI

1. **Lingkup Uji Simulasi & Data:** Evaluasi sebelum–sesudah dilakukan pada lingkungan lokal dengan **2 peserta simulasi** dan **data sintetis** (18 laporan, 10 lokasi), sehingga belum merepresentasikan beban penggunaan aktual selama satu semester penuh.
2. **Batasan Sistem Sesuai Proposal:** Ruang lingkup dibatasi pada Gedung Fakultas Teknik dan tidak mencakup manajemen anggaran perbaikan maupun integrasi inventaris universitas.
3. **Penggunaan AI Generatif:** AI generatif digunakan secara terbatas sebagai alat bantu penyusunan kerangka kode *boilerplate* Laravel, penulisan variasi test PHPUnit, perapian utilitas CSS Tailwind, serta penyuntingan dokumentasi. Seluruh logika bisnis, aturan otorisasi, skema migrasi, pengujian langsung di server lokal dengan MySQL, dan verifikasi **55 test PHPUnit** diperiksa dan dijalankan secara mandiri oleh anggota kelompok. Seluruh pustaka memakai lisensi open-source MIT (Laravel Framework, Breeze, Tailwind CSS, Alpine.js).

---

## H. REFERENSI

1. Anderson, L. W., & Krathwohl, D. R. (Eds.). (2001). *A Taxonomy for Learning, Teaching, and Assessing: A Revision of Bloom's Taxonomy of Educational Objectives*. Longman.
2. Mezirow, J. (1991). *Transformative Dimensions of Adult Learning*. Jossey-Bass.
3. Laravel Documentation (v11.x). *Architecture Concepts, Eloquent ORM, Authorization, Notifications, and Testing*. https://laravel.com/docs/11.x
4. Program Studi Informatika, Fakultas Teknik, Universitas Bengkulu. *Panduan Project Akhir Pemrograman Berbasis Kerangka Kerja (PBKK)*.

---

## LAMPIRAN A & LAMPIRAN B (RINGKASAN)

Dokumen rinci Lampiran A (*Lembar Proposal 1 Halaman & Logbook Kontribusi Hari 1–14*) dan Lampiran B (*Refleksi Individu 200–300 Kata per Anggota & Penilaian Sejawat*) tersimpan lengkap pada:
- [01-proposal-dan-logbook.md](01-proposal-dan-logbook.md)
- [05-refleksi-dan-peer-assessment.md](05-refleksi-dan-peer-assessment.md)
