<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Kata Sandi Default Seeder
    |--------------------------------------------------------------------------
    |
    | Diambil dari environment variable SIPEFA_SEED_PASSWORD agar tidak
    | menyimpan kata sandi secara permanen di dalam kode sumber atau dokumentasi.
    |
    */
    'seed_password' => env('SIPEFA_SEED_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Rentang Hari Deteksi Laporan Ganda
    |--------------------------------------------------------------------------
    |
    | Jumlah hari ke belakang untuk memeriksa laporan aktif dengan lokasi dan
    | kategori yang sama.
    |
    */
    'duplicate_window_days' => (int) env('SIPEFA_DUPLICATE_WINDOW_DAYS', 7),

    /*
    |--------------------------------------------------------------------------
    | Kontak Siaga Petugas Sarpras (Contoh Layanan Kampus)
    |--------------------------------------------------------------------------
    |
    | Nomor telepon layanan darurat fasilitas kampus yang tampil di halaman
    | Hubungi Petugas. Dapat disesuaikan melalui file .env lokal.
    |
    */
    'petugas_phone_display' => env('SIPEFA_PETUGAS_PHONE', '(0736) 000-1122 (Ext. Sarpras FT)'),
    'petugas_phone_tel' => env('SIPEFA_PETUGAS_TEL', '+627360001122'),
    'petugas_service_hours' => 'Senin – Jumat, 08.00 – 16.00 WIB',
];
