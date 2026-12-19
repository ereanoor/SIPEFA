<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPEFA — Sistem Pelaporan Fasilitas Rusak</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col justify-between">
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-9 w-9" />
                    <div>
                        <div class="font-bold text-slate-900 leading-none">SIPEFA</div>
                        <div class="text-xs text-slate-500">Universitas Bengkulu</div>
                    </div>
                </div>
                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 hover:text-slate-900">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                Daftar Pelapor
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Informatika — Universitas Bengkulu
                </span>
                <h1 class="mt-4 text-4xl sm:text-5xl font-bold tracking-tight text-slate-900">
                    Sistem Pelaporan Fasilitas Rusak Fakultas
                </h1>
                <p class="mt-4 text-lg text-slate-600 leading-relaxed">
                    Laporkan kerusakan AC, proyektor, listrik, jaringan, furnitur, maupun sanitasi ruang kuliah dan laboratorium dalam tiket terstruktur dengan status, prioritas, riwayat tindak lanjut, dan deteksi laporan ganda otomatis.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">
                            Masuk ke SIPEFA
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-3 bg-white text-slate-700 font-semibold rounded-lg border border-slate-300 hover:bg-slate-50 transition">
                            Registrasi Mahasiswa / Dosen
                        </a>
                    @endauth
                </div>
            </div>

            <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="font-semibold text-slate-900">Tiket Terpantau</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Setiap laporan mendapat status yang jelas (<span class="font-medium">baru, diproses, selesai, ditolak</span>) dan riwayat tindak lanjut petugas.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="font-semibold text-slate-900">Deteksi Laporan Ganda</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Sistem mendeteksi laporan aktif dengan lokasi dan kategori yang sama dalam 7 hari terakhir sebelum tiket dikirim.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="font-semibold text-slate-900">Hak Akses Berbasis Peran</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Pelapor mengelola laporannya sendiri; Petugas memverifikasi, memproses, menggabungkan duplikat, dan mengelola lokasi.
                    </p>
                </div>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm text-slate-500 flex flex-col sm:flex-row justify-between gap-2">
                <span>SIPEFA — Project Akhir Pemrograman Berbasis Kerangka Kerja</span>
                <span>Informatika, Universitas Bengkulu</span>
            </div>
        </footer>
    </div>
</body>
</html>
