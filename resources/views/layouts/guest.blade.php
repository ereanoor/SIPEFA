<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIPEFA') }} — Universitas Bengkulu</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-50">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
            {{-- Panel Visual Kampus UNIB (Desktop) --}}
            <div class="hidden lg:flex lg:col-span-5 relative overflow-hidden bg-[#0b234d] text-white flex-col justify-between p-10">
                <img
                    src="{{ asset('images/kampus-tugu.jpg') }}"
                    alt="Tugu Universitas Bengkulu"
                    class="absolute inset-0 w-full h-full object-cover object-center opacity-45"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-[#081a3a] via-[#0b234d]/80 to-[#0b234d]/65"></div>

                <div class="relative z-10 flex items-center gap-3.5">
                    <div class="bg-white p-1.5 rounded-xl shadow-md">
                        <x-application-logo class="w-11 h-11" />
                    </div>
                    <div>
                        <div class="text-lg font-bold tracking-tight">SIPEFA</div>
                        <div class="text-xs text-amber-300 font-semibold uppercase tracking-wider">Universitas Bengkulu</div>
                    </div>
                </div>

                <div class="relative z-10 space-y-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/20 text-amber-300 border border-amber-300/30">
                        Sistem Pelaporan Fasilitas Rusak
                    </span>
                    <h1 class="text-3xl font-bold leading-snug">
                        Layanan Digital Pelaporan &amp; Tindak Lanjut Fasilitas Kampus
                    </h1>
                    <p class="text-sm text-blue-100/90 leading-relaxed">
                        Dikelola untuk mendukung kelancaran perkuliahan dan praktikum di lingkungan Fakultas Teknik, Program Studi Informatika, Universitas Bengkulu.
                    </p>
                </div>

                <div class="relative z-10 pt-6 border-t border-white/15 text-xs text-blue-200 flex items-center justify-between">
                    <span>&copy; {{ date('Y') }} SIPEFA — UNIB</span>
                    <span>Transparan &bull; Terpantau &bull; Cepat</span>
                </div>
            </div>

            {{-- Panel Form Autentikasi --}}
            <div class="lg:col-span-7 flex flex-col justify-center items-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-md">
                    <div class="flex flex-col items-center text-center mb-6">
                        <a href="/" class="inline-flex items-center gap-3">
                            <x-application-logo class="w-14 h-14 drop-shadow-sm" />
                            <div class="text-left">
                                <div class="text-2xl font-bold tracking-tight text-[#0b234d]">SIPEFA</div>
                                <div class="text-xs font-medium text-slate-500">Universitas Bengkulu</div>
                            </div>
                        </a>
                    </div>

                    <div class="w-full px-6 py-7 bg-white shadow-md border border-slate-200/80 overflow-hidden rounded-2xl">
                        {{ $slot }}
                    </div>

                    <div class="mt-6 text-center text-xs text-slate-500">
                        <a href="/" class="hover:text-[#0b234d] font-medium transition">&larr; Kembali ke Beranda SIPEFA</a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
