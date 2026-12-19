<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Membuat 10 lokasi contoh di lingkungan Fakultas Teknik.
     */
    public function run(): void
    {
        $locations = [
            ['building' => 'Gedung Fakultas Teknik', 'room' => 'Ruang Kuliah 101'],
            ['building' => 'Gedung Fakultas Teknik', 'room' => 'Ruang Kuliah 102'],
            ['building' => 'Gedung Fakultas Teknik', 'room' => 'Ruang Kuliah 201'],
            ['building' => 'Gedung Fakultas Teknik', 'room' => 'Ruang Kuliah 202'],
            ['building' => 'Gedung Laboratorium Informatika', 'room' => 'Lab Pemrograman 1'],
            ['building' => 'Gedung Laboratorium Informatika', 'room' => 'Lab Jaringan Komputer'],
            ['building' => 'Gedung Laboratorium Informatika', 'room' => 'Lab Basis Data'],
            ['building' => 'Gedung Dekanat Teknik', 'room' => 'Ruang Seminar'],
            ['building' => 'Gedung Dekanat Teknik', 'room' => 'Toilet Lantai 1'],
            ['building' => 'Gedung Fakultas Teknik', 'room' => 'Koridor Lantai 2'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate($location);
        }
    }
}
