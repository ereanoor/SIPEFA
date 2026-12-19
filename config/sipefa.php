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
];
