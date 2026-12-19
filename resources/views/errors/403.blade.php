<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Ditolak | SIPEFA UNIB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-md p-8 text-center">
            <div class="flex justify-center mb-4">
                <x-application-logo class="w-14 h-14" />
            </div>
            <div class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 font-bold text-xs tracking-wider">
                ERROR 403
            </div>
            <h1 class="mt-3 text-2xl font-bold text-[#0b234d]">Akses Ditolak</h1>
            <p class="mt-2 text-sm text-slate-600">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman atau melakukan aksi ini.' }}
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">
                    Kembali
                </a>
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="px-4 py-2 text-sm font-semibold text-white bg-[#0b234d] rounded-lg hover:bg-[#133473]">
                    {{ auth()->check() ? 'Dashboard' : 'Beranda' }}
                </a>
            </div>
        </div>
    </div>
</body>
</html>
