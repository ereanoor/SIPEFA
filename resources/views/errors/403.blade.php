<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Ditolak | SIPEFA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-xl border border-slate-200 shadow-sm p-8 text-center">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-rose-100 text-rose-600 font-bold text-xl">
                403
            </div>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">Akses Ditolak</h1>
            <p class="mt-2 text-sm text-slate-600">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman atau melakukan aksi ini.' }}
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">
                    Kembali
                </a>
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                    {{ auth()->check() ? 'Dashboard' : 'Beranda' }}
                </a>
            </div>
        </div>
    </div>
</body>
</html>
