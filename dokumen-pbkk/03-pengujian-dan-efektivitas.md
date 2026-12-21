# Pengujian Teknis, Uji Calon Pengguna, Efektivitas, dan Revisi

## 1. Skenario Pengujian Teknis (14 Skenario — Minimal 8 Wajib)

Pengujian mencakup skenario **normal**, **input tidak valid**, **akses tanpa izin**, dan **kasus batas (*edge cases*)**.

| No | Kategori | Skenario Uji | Ekspektasi Sistem | Status |
| --- | --- | --- | --- | --- |
| 1 | Normal | Pelapor membuat laporan valid beserta bukti foto (`jpg`/`png`) | Tersimpan dengan status `baru` (*Menunggu Verifikasi*), file foto tersimpan di disk `public`, tercatat di `report_updates`, notifikasi dikirim ke petugas. | Lulus |
| 2 | Normal | Pelapor mengubah atau membatalkan laporan miliknya sendiri saat status `baru` | Data/foto terbarui atau terhapus bersih termasuk file foto lamanya. | Lulus |
| 3 | Normal | Petugas memverifikasi (`diverifikasi`), memproses (`diproses`), lalu menyelesaikan (`selesai`) | Status dan catatan kronologis tercatat di `report_updates` sesuai urutan waktu. | Lulus |
| 4 | Normal | Petugas mengelola data master lokasi (`locations`) dan akun (`users`) | CRUD `locations` dan `users` berhasil tersimpan. | Lulus |
| 5 | Normal | Pelapor menghubungi petugas via **Chat** atau **Telepon** + petugas membaca notifikasi | Notifikasi masuk ke pusat notifikasi petugas dan status `unread_count` berkurang setelah ditandai terbaca. | Lulus |
| 6 | Normal | Petugas membuka **Rekapitulasi** dan mengunduh **Ekspor CSV** terfilter | Ringkasan per lokasi/kategori tampil dan file CSV UTF-8 terunduh sesuai filter. | Lulus |
| 7 | Input Tidak Valid | Pelapor mengirim form dengan judul kosong, deskripsi <10 karakter, atau kategori tidak valid | Ditolak validasi FormRequest dan diarahkan kembali dengan pesan error berbahasa Indonesia. | Lulus |
| 8 | Input Tidak Valid | Pelapor memilih kanal **Telepon** tanpa mengisi nomor telepon, atau membuat lokasi/email duplikat | Ditolak validasi (`phone`, `room`, `email`) dan tidak tersimpan ke database. | Lulus |
| 9 | Akses Tanpa Izin | Pengguna belum login mengakses `/dashboard`, `/reports`, atau `/locations` | Dialihkan ke halaman `/login`. | Lulus |
| 10 | Akses Tanpa Izin | Pelapor mengakses fitur khusus petugas (`locations`, `users`, `notifications`, `recapitulation`, ubah status, gabung duplikat) | Mendapat respons **HTTP 403 Forbidden** dari middleware `role` dan Policy. | Lulus |
| 11 | Akses Tanpa Izin | Pelapor A mencoba melihat, mengubah, atau membatalkan laporan milik Pelapor B | Mendapat respons **HTTP 403 Forbidden** dari `ReportPolicy`. | Lulus |
| 12 | Kasus Batas | Pelapor mengirim laporan dengan lokasi & kategori yang sama dengan tiket aktif < 7 hari | Peringatan duplikat muncul dengan opsi **Batal** atau **Tetap kirim laporan** (`force_submit=1`); jika > 7 hari atau sudah `selesai`, tidak memicu peringatan. | Lulus |
| 13 | Kasus Batas | Petugas mencoba memundurkan status dari `selesai` ke `diproses`, atau dari `diverifikasi` ke `baru` | Ditolak oleh `canTransitionTo()` dan `UpdateReportStatusRequest` dengan error validasi. | Lulus |
| 14 | Kasus Batas | Petugas mencoba menghapus lokasi/akun yang masih memiliki laporan, atau menghapus akunnya sendiri | Ditolak dengan pesan error yang aman demi menjaga integritas referensi data. | Lulus |

---

## 2. Bukti Hasil Pengujian Otomatis (PHPUnit)

Pengujian otomatis dijalankan menggunakan **PHPUnit 11.5.58** dengan konfigurasi `phpunit.xml` (SQLite `:memory:` dan trait `RefreshDatabase`) setelah seluruh pembaruan fitur selesai:

- **Perintah Eksekusi:**
  `php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit --testdox`
- **Ringkasan Hasil Aktual:**
  `OK (55 tests, 254 assertions)` — seluruh 55 pengujian lulus tanpa kegagalan ataupun *skipped test*:
  - `ReportWorkflowTest` (11 test): pembuatan laporan, perubahan status `diproses` & `diverifikasi`, penolakan mundur dari `selesai` dan `diverifikasi`, validasi input, otorisasi 403 & redirect login, kepemilikan laporan antar pelapor, edit/hapus saat `baru`, serta upload/ganti/hapus bukti foto.
  - `DuplicateReportDetectionTest` (4 test): deteksi real-time JSON + blokir konfirmasi submit dalam 7 hari, `force_submit`, pengecualian >7 hari / status `selesai`, dan penggabungan duplikat oleh petugas.
  - `PetugasNotificationTest` (5 test): notifikasi laporan baru, kanal chat, validasi nomor kanal telepon, proteksi 403 pelapor, dan baca/tandai semua notifikasi.
  - `RecapitulationTest` (2 test): proteksi 403 pelapor dan tampilan rekapitulasi + unduh CSV terfilter oleh petugas.
  - `LocationManagementTest` (3 test), `UserManagementTest` (5 test), `Auth & Profile` (23 test), dan `ExampleTest` (2 test).

---

## 3. Uji Calon Pengguna / Peserta Simulasi & Revisi Berdasarkan Temuan

Uji coba simulasi dilakukan bersama **2 peserta simulasi** yang memerankan skenario sebagai **Pelapor (Mahasiswa)** dan **Petugas (Pengelola Sarpras Fakultas Teknik)**:

| Peserta Simulasi | Peran Uji | Tugas yang Dijalankan | Temuan & Masukan |
| --- | --- | --- | --- |
| **Peserta 1** | Pelapor (Mahasiswa Informatika) | Mendaftar/login, mengecek laporan duplikat, mengirim laporan AC rusak, memantau status, serta menghubungi petugas. | (1) Pelapor ingin dapat melampirkan **bukti foto kerusakan** agar kondisi terlihat jelas tanpa mengetik terlalu panjang; (2) Pada beranda, poin 1-2-3 awalnya lebih menjelaskan teknis alih-alih fungsi manfaat web bagi pengguna. |
| **Peserta 2** | Petugas (Pengelola Sarpras) | Memverifikasi tiket masuk, memeriksa notifikasi baru/chat/telepon, menggabungkan duplikat, dan membuat rekap laporan bulanan. | (1) Membutuhkan status **Diverifikasi** sebelum **Diproses** agar sesuai SOP/Proposal; (2) Membutuhkan **halaman Rekapitulasi & ekspor CSV** tanpa harus merekap tabel laporan satu per satu; (3) Membutuhkan fitur **Manajemen Akun** dan **Notifikasi** real-time untuk aduan mendesak. |

### Revisi Aplikasi yang Dilakukan Berdasarkan Temuan:
1. **Penambahan Upload Bukti Foto Kerusakan (`photo_path`):** Menambahkan input gambar (`JPG/PNG/WEBP`, maks. 2 MB) lengkap dengan pratinjau Alpine.js, tampilan foto di detail tiket, serta pengelolaan file lama saat edit/batal.
2. **Penambahan Status `Menunggu Verifikasi` dan `Diverifikasi`:** Menyelaraskan siklus tiket dengan Proposal Bab I (`Menunggu Verifikasi` -> `Diverifikasi` -> `Diproses` -> `Selesai` / `Ditolak`) beserta penguncian mundur status.
3. **Penambahan Modul Rekapitulasi & Ekspor CSV + Pusat Notifikasi & Hubungi Petugas + Manajemen Akun:** Petugas kini memperoleh notifikasi instan (laporan baru, chat, telepon), dapat mengelola akun pengguna, dan mengekspor rekapitulasi per lokasi/kategori ke CSV/PDF.
4. **Penyempurnaan Landing Page & Dashboard:** Mengubah kartu 01–03 beranda menjadi penjelasan fungsi layanan web yang mudah dipahami pengguna awam dan merapikan dashboard analitik bernuansa Universitas Bengkulu.

---

## 4. Pengukuran Efektivitas (Sebelum vs Sesudah) & Keterbatasan

Evaluasi efektivitas diukur dengan membandingkan **alur manual (laporan chat/lisan)** (*sebelum*) terhadap **alur menggunakan SIPEFA** (*sesudah*) melalui simulasi 4 tugas inti pada 2 peserta uji:
1. Membuat/mengirim aduan fasilitas lengkap dengan lokasi, kategori, urgensi, dan foto.
2. Mengecek apakah kerusakan di ruangan yang sama sudah pernah dilaporkan sebelumnya.
3. Memperbarui status & melacak riwayat penanganan secara transparan.
4. Menyusun rekapitulasi kerusakan per lokasi dan kategori.

| Indikator Efektivitas | Sebelum (Proses Manual Chat / Lisan) | Sesudah (Menggunakan SIPEFA) | Perubahan |
| --- | --- | --- | --- |
| **Tingkat Keberhasilan Tugas (*Task Completion Rate*)** | **2 / 4 tugas tuntas terstruktur (50%)** — aduan terkirim, namun pelacakan riwayat dan cek duplikasi sering gagal/terlewat. | **4 / 4 tugas tuntas terstruktur (100%)** — seluruh alur pelaporan, cek duplikat, update status, dan rekap berhasil diselesaikan. | **+50% keberhasilan terstruktur** |
| **Rata-rata Waktu Penyelesaian 1 Siklus Lapor + Cek Duplikat + Rekap (Indikator Tambahan)** | ~4–6 menit (harus bertanya ke admin, mencari riwayat chat lama, lalu menyalin ulang ke spreadsheet). | ~45–75 detik (form terstruktur, deteksi duplikat otomatis < 1 detik, rekap CSV 1 klik). | **Lebih cepat ~4x** |
| **Jumlah Langkah & Potensi Kesalahan Duplikasi** | 6–8 langkah manual lintas kanal; laporan ganda pada ruangan yang sama tetap lolos tanpa peringatan. | 3–4 langkah dalam 1 portal; laporan serupa dalam 7 hari langsung memunculkan peringatan konfirmasi sebelum disimpan. | **Risiko duplikasi terdeteksi sejak input** |

### Keterbatasan Pengukuran & Aplikasi
1. **Lingkup Uji Simulasi:** Pengukuran sebelum–sesudah dilakukan pada lingkungan lokal dengan **2 peserta simulasi** dan **data contoh sintetis** (18 laporan, 10 lokasi), sehingga belum merepresentasikan beban lalu lintas produksi selama satu semester penuh di seluruh fakultas.
2. **Lingkup Ruang & Sistem:** Sesuai Batasan Masalah pada Proposal Bab I, sistem difokuskan pada Gedung Fakultas Teknik serta tidak mencakup manajemen anggaran perbaikan maupun integrasi langsung dengan basis data inventaris/BMN universitas.
3. **Koneksi & Notifikasi Eksternal:** Notifikasi saat ini berjalan di dalam sistem (database notifications + polling dashboard) dan belum dihubungkan ke gateway WhatsApp/SMTP eksternal berbayar.
