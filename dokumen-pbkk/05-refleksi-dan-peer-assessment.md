# Lampiran B — Refleksi Individu & Penilaian Sejawat (Peer Assessment)

---

## Bagian 1. Refleksi Individu (200–300 Kata per Anggota)

### 1. R. Noor Fikhri (`G1A024075`) — Backend, Basis Data & Pembuat Sistem

Pada awal pengembangan SIPEFA, saya berasumsi bahwa sistem pelaporan fasilitas cukup dibangun sebagai aplikasi CRUD biasa yang menyimpan keluhan teks dan mengubah status laporan. Saya juga mengira mekanisme pencegahan laporan ganda cukup dilakukan petugas dengan membaca daftar laporan masuk secara manual. Asumsi tersebut berubah setelah kami mengkaji alur nyata di Fakultas Teknik dan melihat skenario ketika beberapa mahasiswa melaporkan kerusakan AC atau proyektor di ruangan yang sama dalam waktu berdekatan: tanpa pengecekan di sisi sistem, antrean laporan menumpuk dan teknisi sulit memilah aduan prioritas.

Dalam proyek ini saya bertanggung jawab penuh merancang arsitektur dan membangun sistem berbasis Laravel 11 MVC. Kontribusi kode saya meliputi perancangan lima tabel berelasi melalui migrasi dan seeder, implementasi otorisasi berlapis melalui middleware `EnsureUserHasRole`, `ReportPolicy`, `LocationPolicy`, dan `UserPolicy`, pembangunan service `DuplicateReportDetector`, alur `ReportController`, sistem notifikasi petugas dan kanal hubungi petugas, hingga modul `RecapitulationController` untuk ekspor CSV. Setelah tahap pengujian teknis dan simulasi pengguna, kami merevisi aplikasi dengan menambahkan unggah bukti foto kerusakan, menyelaraskan status `Menunggu Verifikasi` dan `Diverifikasi` sesuai Proposal Bab I, serta memperbaiki kompatibilitas query antara MySQL produksi dan SQLite pengujian. Pada proyek berikutnya, saya akan memulai pengembangan dengan uji prototipe lebih awal bersama pengguna lapangan agar kebutuhan seperti bukti foto dan format rekapitulasi langsung masuk sejak perancangan skema awal.

---

### 2. Arya Pratama (`G1A024061`) — Frontend & Integrasi

Awalnya saya beranggapan bahwa antarmuka aplikasi pelaporan internal kampus tidak memerlukan perhatian khusus terhadap tata letak visual selama formulir input berfungsi. Namun ketika diuji coba dalam simulasi pengguna, tampilan awal yang terlalu polos membuat pengguna baru kurang memahami fungsi utama portal dan kesulitan membedakan status tiket yang sudah diverifikasi, sedang diproses, atau selesai. Bukti dari uji simulasi tersebut mengubah cara pandang saya bahwa kejelasan visual dan umpan balik antarmuka sangat memengaruhi keberhasilan pengguna menyelesaikan tugas tanpa bantuan operator.

Kontribusi saya berfokus pada perancangan tampilan Blade, penataan tema warna navy dan emas khas Universitas Bengkulu dengan Tailwind CSS, serta integrasi komponen interaktif Alpine.js. Saya menyusun ulang halaman beranda agar langsung menjelaskan tiga fungsi utama layanan SIPEFA, mengintegrasikan foto kampus dan logo UNIB, menata ulang dashboard berbasis sidebar responsif agar ringkas di layar laptop maupun ponsel, serta mengintegrasikan tampilan peringatan laporan ganda real-time, pratinjau bukti foto sebelum dikirim, dan dropdown lonceng notifikasi petugas. Setelah evaluasi uji pengguna, saya memperbaiki kejelasan badge status termasuk label `Menunggu Verifikasi` dan `Diverifikasi`, merapikan halaman detail laporan agar bukti foto tampil proporsional, serta menambahkan mode cetak bersih pada halaman rekapitulasi petugas. Pada proyek berikutnya, saya akan membuat *wireframe* alur responsif dan daftar komponen antarmuka terlebih dahulu sebelum masuk ke pengkodean Blade agar perubahan tampilan di akhir tidak memerlukan penyesuaian berulang.

---

### 3. M. Arrfiqi Yoga Dinanti (`G1A024085`) — QA, Pengujian & Dokumentasi

Asumsi awal saya sebelum pengujian adalah bahwa jika sebuah fitur dapat berjalan lancar melalui uji klik manual di browser untuk skenario normal, maka aplikasi sudah layak digunakan. Asumsi ini berubah ketika kami mulai menyusun pengujian kasus batas dan akses tidak sah. Tanpa pengujian otomatis sisi server, celah seperti pelapor yang mencoba mengedit laporan milik pelapor lain, petugas yang tidak sengaja memundurkan status laporan yang sudah selesai, atau penghapusan lokasi yang masih dipakai tiket sangat mudah terlewat oleh pengujian manual biasa.

Kontribusi saya berfokus pada penyusunan skenario uji terstruktur, validasi pengujian otomatis PHPUnit dengan `RefreshDatabase`, pelaksanaan simulasi bersama calon pengguna, serta penyusunan dokumentasi teknis dan laporan kelompok. Saya menyusun dan memverifikasi skenario pengujian yang mencakup alur normal, validasi input kosong atau format salah, proteksi HTTP 403 lintas peran, deteksi duplikat dalam rentang tujuh hari, pengunggahan bukti foto, notifikasi chat/telepon petugas, serta ekspor rekapitulasi CSV hingga seluruh lima puluh lima test berjalan sukses. Dari hasil evaluasi simulasi bersama peserta uji, kami merekomendasikan penambahan bukti foto, status `Diverifikasi`, serta fitur ekspor rekapitulasi agar sesuai dengan kebutuhan pengelola sarana prasarana. Pada proyek berikutnya, saya akan menerapkan pendekatan pengujian lebih dini bersamaan dengan setiap fitur selesai dibangun dan melibatkan lebih banyak responden kampus agar pengukuran efektivitas semakin representatif.

---

## Bagian 2. Penilaian Sejawat (Peer Assessment)

Skala skor: **1** = sangat terbatas, **2** = cukup, **3** = baik, **4** = sangat baik.

| Nama Rekan & NPM | Kontribusi | Kolaborasi | Tanggung Jawab | Bukti Singkat Kontribusi |
| --- | :---: | :---: | :---: | --- |
| **R. Noor Fikhri (`G1A024075`)** | 4 | 4 | 4 | Merancang arsitektur MVC, seluruh backend Laravel 11, migrasi/seeder, Policy keamanan, `DuplicateReportDetector`, notifikasi, bukti foto, dan ekspor CSV. |
| **Arya Pratama (`G1A024061`)** | 4 | 4 | 4 | Menyusun antarmuka Blade + Tailwind CSS bernuansa UNIB, integrasi Alpine.js (deteksi duplikat real-time, pratinjau foto, notifikasi), dan tampilan dashboard/landing. |
| **M. Arrfiqi Yoga Dinanti (`G1A024085`)** | 4 | 4 | 4 | Merumuskan 14 skenario uji, memverifikasi 55 test PHPUnit, melakukan simulasi uji pengguna sebelum–sesudah, serta menyusun laporan dan slide presentasi. |
