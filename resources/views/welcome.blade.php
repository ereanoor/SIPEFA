<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPEFA — Sistem Pelaporan Fasilitas Rusak | Universitas Bengkulu</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col">
        {{-- Header Institusi --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10" />
                    <div>
                        <div class="font-bold text-base text-[#0b234d] leading-none">SIPEFA</div>
                        <div class="text-xs text-slate-500 mt-0.5">Universitas Bengkulu</div>
                    </div>
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-[#0b234d] text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-[#133473] transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-slate-700 hover:text-[#0b234d] transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-[#0b234d] text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-[#133473] transition">
                                Daftar Pelapor
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        {{-- Hero Banner Kampus Universitas Bengkulu --}}
        <section class="relative overflow-hidden bg-[#0b234d] text-white">
            <img
                src="{{ asset('images/kampus-rektorat.jpg') }}"
                alt="Gedung Rektorat Universitas Bengkulu"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-40"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#071836]/95 via-[#0b234d]/85 to-[#0b234d]/55"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur border border-amber-300/35 text-xs font-semibold text-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        Informatika &bull; Universitas Bengkulu
                    </div>

                    <h1 class="mt-5 text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        Sistem Pelaporan Fasilitas Rusak Fakultas
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-blue-100/95 leading-relaxed max-w-2xl">
                        Ubah laporan chat atau lisan menjadi tiket layanan digital yang terdata rapi. Laporkan kerusakan AC, proyektor, listrik, jaringan, furnitur, maupun sanitasi ruang kuliah dan laboratorium lengkap dengan prioritas serta riwayat tindak lanjut.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3.5">
                        @auth
                            <a href="{{ route('reports.create') }}" class="inline-flex items-center px-6 py-3 bg-amber-400 text-slate-950 font-bold rounded-xl shadow-md hover:bg-amber-300 transition">
                                + Buat Laporan Baru
                            </a>
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-white/10 text-white font-semibold rounded-xl border border-white/25 hover:bg-white/20 transition">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-amber-400 text-slate-950 font-bold rounded-xl shadow-md hover:bg-amber-300 transition">
                                Masuk ke Portal SIPEFA
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-white/10 text-white font-semibold rounded-xl border border-white/25 hover:bg-white/20 transition">
                                Registrasi Mahasiswa / Dosen
                            </a>
                        @endauth
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 max-w-lg pt-6 border-t border-white/15 text-sm">
                        <div>
                            <div class="text-xl font-bold text-amber-300">2 Peran</div>
                            <div class="text-xs text-blue-100/80">Pelapor &amp; Petugas</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-amber-300">7 Hari</div>
                            <div class="text-xs text-blue-100/80">Deteksi Duplikat Aktif</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-amber-300">100%</div>
                            <div class="text-xs text-blue-100/80">Riwayat Tercatat</div>
                        </div>
                    </div>
                </div>

                {{-- Kartu Visual Kampus & Contoh Tiket --}}
                <div class="lg:col-span-5">
                    <div class="bg-white text-slate-900 rounded-2xl shadow-2xl overflow-hidden border border-white/20">
                        <div class="relative h-48 overflow-hidden">
                            <img
                                src="{{ asset('images/kampus-aerial.jpg') }}"
                                alt="Kawasan Kampus Universitas Bengkulu"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                            <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-white">
                                <div class="flex items-center gap-2.5">
                                    <div class="bg-white p-1 rounded-lg">
                                        <x-application-logo class="w-7 h-7" />
                                    </div>
                                    <div class="text-xs leading-tight">
                                        <div class="font-bold">Portal Sarana &amp; Prasarana</div>
                                        <div class="text-blue-100">Universitas Bengkulu</div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500 text-white">
                                    Online
                                </span>
                            </div>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Alur Status Tiket SIPEFA
                            </div>
                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div class="p-3 rounded-xl bg-sky-50 border border-sky-100">
                                    <div class="font-bold text-sky-800">1. Menunggu Verifikasi</div>
                                    <div class="text-sky-700/80 mt-0.5">Tiket &amp; bukti foto masuk</div>
                                </div>
                                <div class="p-3 rounded-xl bg-indigo-50 border border-indigo-100">
                                    <div class="font-bold text-indigo-800">2. Diverifikasi</div>
                                    <div class="text-indigo-700/80 mt-0.5">Valid &amp; siap ditangani</div>
                                </div>
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-100">
                                    <div class="font-bold text-amber-800">3. Diproses</div>
                                    <div class="text-amber-700/80 mt-0.5">Sedang diperbaiki teknisi</div>
                                </div>
                                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                                    <div class="font-bold text-emerald-800">4. Selesai</div>
                                    <div class="text-emerald-700/80 mt-0.5">Fasilitas pulih normal</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fungsi Utama Web SIPEFA --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0b234d] flex items-center justify-center font-bold text-lg border border-blue-100">
                        01
                    </div>
                    <h2 class="mt-4 font-bold text-lg text-slate-900">Pusat Pengaduan Fasilitas</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Menyediakan wadah resmi bagi mahasiswa dan dosen untuk melaporkan kerusakan fasilitas perkuliahan maupun laboratorium agar tidak tercecer atau hilang.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-lg border border-amber-100">
                        02
                    </div>
                    <h2 class="mt-4 font-bold text-lg text-slate-900">Percepatan Penanganan Petugas</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Membantu petugas sarana prasarana memetakan prioritas perbaikan fasilitas kampus, menghindari laporan ganda, serta merespons keluhan lebih cepat.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg border border-emerald-100">
                        03
                    </div>
                    <h2 class="mt-4 font-bold text-lg text-slate-900">Transparansi Status Layanan</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Memberikan kepastian informasi dan riwayat perkembangan perbaikan fasilitas secara terbuka agar sivitas akademika dapat memantau hingga tuntas.
                    </p>
                </div>
            </div>

            {{-- Galeri Identitas Universitas Bengkulu --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
                <div class="lg:col-span-5 h-64 lg:h-full min-h-[260px] relative">
                    <img
                        src="{{ asset('images/kampus-tugu.jpg') }}"
                        alt="Tugu Depan Universitas Bengkulu"
                        class="w-full h-full object-cover"
                    />
                </div>
                <div class="lg:col-span-7 p-8 sm:p-10 space-y-4">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="w-10 h-10" />
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Lingkungan Kampus</div>
                            <h3 class="text-xl font-bold text-[#0b234d]">Universitas Bengkulu — Fakultas Teknik</h3>
                        </div>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        SIPEFA mencakup pencatatan kerusakan di ruang kuliah, laboratorium praktikum informatika, ruang seminar, hingga fasilitas umum koridor dan sanitasi agar kegiatan akademik berjalan optimal.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-2 text-xs font-medium text-slate-700">
                        <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200">Gedung Fakultas Teknik</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200">Gedung Lab Informatika</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200">Gedung Dekanat Teknik</span>
                    </div>
                </div>
            </div>

            {{-- Tim Pengembang Project Akhir PBKK --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Tim Pengembang</div>
                        <h3 class="text-xl font-bold text-[#0b234d]">Kelompok 11 Project Akhir PBKK — Informatika UNIB</h3>
                    </div>
                    <span class="inline-flex items-center self-start sm:self-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#0b234d] border border-blue-100">
                        Semester VII &bull; Kelompok 11 (3 Mahasiswa)
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-[#0b234d] text-amber-300 font-bold text-sm flex items-center justify-center shrink-0">
                            RN
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">R. Noor Fikhri</div>
                            <div class="text-xs font-mono text-[#0b234d] font-semibold">G1A024075</div>
                            <div class="mt-1 text-xs text-slate-600">Backend, Basis Data &amp; Arsitektur Sistem</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-amber-400 text-slate-950 font-bold text-sm flex items-center justify-center shrink-0">
                            AP
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">Arya Pratama</div>
                            <div class="text-xs font-mono text-[#0b234d] font-semibold">G1A024061</div>
                            <div class="mt-1 text-xs text-slate-600">Frontend, Antarmuka &amp; Integrasi</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold text-sm flex items-center justify-center shrink-0">
                            MY
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">M. Arrfiqi Yoga Dinanti</div>
                            <div class="text-xs font-mono text-[#0b234d] font-semibold">G1A024085</div>
                            <div class="mt-1 text-xs text-slate-600">QA, Pengujian &amp; Dokumentasi</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="mt-auto bg-[#0b234d] text-blue-100 border-t-2 border-amber-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
                <div class="flex items-center gap-3">
                    <div class="bg-white p-1 rounded-lg">
                        <x-application-logo class="w-7 h-7" />
                    </div>
                    <span><strong>SIPEFA</strong> — Sistem Pelaporan Fasilitas Rusak</span>
                </div>
                <span class="text-xs text-blue-200">
                    Project Akhir Pemrograman Berbasis Kerangka Kerja &bull; Informatika, Universitas Bengkulu
                </span>
            </div>
        </footer>
    </div>
</body>
</html>
