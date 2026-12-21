# Kerangka Presentasi (Maksimal 8 Slide — 15 Menit)

**Alokasi Waktu (Panduan PBKK):** 5 menit paparan + 5 menit demo langsung + 5 menit tanya jawab individu.

---

## Slide 1 — Judul & Identitas Kelompok
- **Judul:** SIPEFA — Sistem Pelaporan Fasilitas Rusak di Gedung Fakultas Teknik Universitas Bengkulu
- **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) • Informatika UNIB
- **Anggota Kelompok 11 & Peran:**
  - **R. Noor Fikhri (`G1A024075`)** — Backend, Basis Data & Pembuat Sistem
  - **Arya Pratama (`G1A024061`)** — Frontend & Integrasi
  - **M. Arrfiqi Yoga Dinanti (`G1A024085`)** — QA, Pengujian & Dokumentasi

## Slide 2 — Latar Belakang Masalah & Kritik Asumsi Awal
- **Masalah Nyata:** Pelaporan manual lewat chat/lisan di Gedung Fakultas Teknik membuat laporan tercecer, duplikatif, tanpa bukti foto, dan tanpa rekapitulasi digital.
- **Asumsi Awal yang Dikritisi:** Awalnya dikira form CRUD teks biasa sudah cukup; kenyataannya tanpa deteksi duplikat otomatis, status bertahap, dan bukti foto, teknisi tetap kewalahan dan pelapor tidak mendapat kepastian.

## Slide 3 — Perbandingan Alternatif Desain & Pilihan Arsitektur
- **Alternatif Arsitektur:** Monolith **Laravel 11 MVC + Service + Blade/Alpine.js** (dipilih) vs Backend API + SPA terpisah -> dipilih demi kecepatan pengembangan, otorisasi server terpusat (`Policy`), dan kemudahan uji otomatis.
- **Alternatif Deteksi Duplikat:** Kueri deterministik `location_id + category + status aktif + 7 hari` (dipilih) vs *fuzzy text matching* -> lebih konsisten dan cepat dengan *composite index*.

## Slide 4 — Arsitektur MVC & ERD (5 Entitas Berelasi)
- Tampilkan diagram alur MVC (`Middleware -> FormRequest -> Policy -> Controller -> Service -> Eloquent`).
- Tampilkan ERD 5 entitas: `users`, `locations`, `reports` (dengan `photo_path` & self-FK `duplicate_of`), `report_updates`, dan `notifications`.

## Slide 5 — Fitur Utama & Kontribusi Orisinal
- **Untuk Pelapor:** Buat tiket + **upload bukti foto**, **deteksi laporan ganda otomatis** (real-time + konfirmasi), pantau timeline status (`Menunggu Verifikasi -> Diverifikasi -> Diproses -> Selesai`), dan fitur **Hubungi Petugas (Chat/Telepon)**.
- **Untuk Petugas:** Dashboard analitik, **pusat notifikasi real-time**, verifikasi/proses/kunci status selesai, **gabung laporan duplikat**, kelola lokasi & akun, serta **Rekapitulasi & Ekspor CSV/PDF**.

## Slide 6 — Demo Langsung Aplikasi (Alur 5 Menit)
*(Checklist demo langsung di `http://127.0.0.1:8000`):*
1. **Landing Page UNIB (`/`):** Tunjukkan fungsi layanan & info kelompok.
2. **Login Pelapor (`pelapor1@example.test` / `sipefa123`):** Buat laporan di lokasi & kategori yang sudah punya tiket aktif -> tunjukkan peringatan **Deteksi Duplikat Otomatis** -> unggah **bukti foto** -> kirim **Hubungi Petugas**.
3. **Login Petugas (`petugas@example.test` / `sipefa123`):** Buka **Notifikasi** (masuk laporan baru + pesan chat/telepon), ubah status ke **Diverifikasi / Diproses**, gabungkan tiket duplikat, dan buka **Rekapitulasi & Unduh CSV**.

## Slide 7 — Pengujian Teknis, Uji Pengguna & Revisi
- **Pengujian Otomatis (PHPUnit):** **55 test, 254 assertions — 100% Lulus** (`RefreshDatabase`), mencakup normal, validasi input, otorisasi `403`, batas 7 hari, kunci status final, foto, notifikasi, dan rekap CSV.
- **Revisi dari Uji Pengguna:** Penambahan **bukti foto kerusakan**, status **`Menunggu Verifikasi` & `Diverifikasi`**, serta **Rekapitulasi & Ekspor CSV**.

## Slide 8 — Pengukuran Efektivitas, Keterbatasan & Kesimpulan
- **Efektivitas (Sebelum vs Sesudah):** Keberhasilan tugas terstruktur naik dari **50% -> 100%**, waktu 1 siklus lapor–verifikasi–rekap **~4x lebih cepat**, dan risiko laporan ganda langsung terdeteksi sejak input.
- **Keterbatasan:** Evaluasi masih menggunakan data sintetis dan 2 peserta simulasi lokal; belum mencakup integrasi inventaris BMN universitas atau gateway notifikasi eksternal.
- **Penutup:** SIPEFA siap mendigitalisasi manajemen aduan fasilitas Fakultas Teknik UNIB secara transparan dan akuntabel.
