<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Membuat 18 laporan sintetis beserta riwayat tindak lanjut,
     * termasuk 2 pasangan laporan aktif yang berpotensi duplikat.
     */
    public function run(): void
    {
        if (Report::query()->exists()) {
            return;
        }

        $petugas = User::where('email', 'petugas@example.test')->firstOrFail();
        $pelapor1 = User::where('email', 'pelapor1@example.test')->firstOrFail();
        $pelapor2 = User::where('email', 'pelapor2@example.test')->firstOrFail();
        $pelapor3 = User::where('email', 'pelapor3@example.test')->firstOrFail();

        $locations = Location::all()->keyBy('room');
        $now = Carbon::now();

        // Pasangan duplikat 1: Lab Pemrograman 1 + kategori 'ac' (aktif dalam 7 hari)
        $dupPair1Main = $this->createReportWithHistory([
            'user_id' => $pelapor1->id,
            'location_id' => $locations['Lab Pemrograman 1']->id,
            'title' => 'AC Lab Pemrograman 1 tidak dingin sejak pagi',
            'description' => 'Unit AC bagian depan mengeluarkan udara panas dan indikator berkedip merah saat praktikum berlangsung.',
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
            'status' => Report::STATUS_DIPROSES,
            'created_at' => $now->copy()->subDays(3),
        ], $petugas, [
            ['status' => Report::STATUS_BARU, 'note' => 'Laporan dibuat oleh pelapor.', 'by' => $pelapor1, 'at' => $now->copy()->subDays(3)],
            ['status' => Report::STATUS_DIPROSES, 'note' => 'Teknisi HVAC dijadwalkan mengecek unit kompresor.', 'by' => $petugas, 'at' => $now->copy()->subDays(2)],
        ]);

        $this->createReportWithHistory([
            'user_id' => $pelapor2->id,
            'location_id' => $locations['Lab Pemrograman 1']->id,
            'title' => 'Pendingin ruangan Lab Pemrograman 1 mati total',
            'description' => 'Ruangan terasa pengap karena dua unit AC di sisi utara tidak menyala sama sekali.',
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_SEDANG,
            'status' => Report::STATUS_BARU,
            'created_at' => $now->copy()->subDay(),
        ], $petugas, [
            ['status' => Report::STATUS_BARU, 'note' => 'Laporan dibuat oleh pelapor.', 'by' => $pelapor2, 'at' => $now->copy()->subDay()],
        ]);

        // Pasangan duplikat 2: Ruang Kuliah 101 + kategori 'proyektor' (aktif dalam 7 hari)
        $this->createReportWithHistory([
            'user_id' => $pelapor2->id,
            'location_id' => $locations['Ruang Kuliah 101']->id,
            'title' => 'Proyektor Ruang Kuliah 101 layar buram dan berkedip',
            'description' => 'Tampilan proyektor di Ruang 101 berwarna kekuningan dan mati sendiri setelah 10 menit digunakan.',
            'category' => Report::CATEGORY_PROYEKTOR,
            'priority' => Report::PRIORITY_TINGGI,
            'status' => Report::STATUS_BARU,
            'created_at' => $now->copy()->subDays(2),
        ], $petugas, [
            ['status' => Report::STATUS_BARU, 'note' => 'Laporan dibuat oleh pelapor.', 'by' => $pelapor2, 'at' => $now->copy()->subDays(2)],
        ]);

        $this->createReportWithHistory([
            'user_id' => $pelapor3->id,
            'location_id' => $locations['Ruang Kuliah 101']->id,
            'title' => 'LCD Proyektor Ruang 101 tidak menampilkan gambar',
            'description' => 'Kabel HDMI sudah terpasang ke laptop tetapi proyektor hanya menampilkan layar biru.',
            'category' => Report::CATEGORY_PROYEKTOR,
            'priority' => Report::PRIORITY_TINGGI,
            'status' => Report::STATUS_BARU,
            'created_at' => $now->copy()->subHours(6),
        ], $petugas, [
            ['status' => Report::STATUS_BARU, 'note' => 'Laporan dibuat oleh pelapor.', 'by' => $pelapor3, 'at' => $now->copy()->subHours(6)],
        ]);

        // 1 laporan contoh yang sudah digabung (ditolak karena duplikat)
        $this->createReportWithHistory([
            'user_id' => $pelapor3->id,
            'location_id' => $locations['Lab Pemrograman 1']->id,
            'title' => 'AC di Lab Pemrograman 1 hanya keluar angin',
            'description' => 'Suhu ruangan mencapai 31 derajat karena AC tidak mengeluarkan udara dingin.',
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_SEDANG,
            'status' => Report::STATUS_DITOLAK,
            'duplicate_of' => $dupPair1Main->id,
            'created_at' => $now->copy()->subDays(2),
        ], $petugas, [
            ['status' => Report::STATUS_BARU, 'note' => 'Laporan dibuat oleh pelapor.', 'by' => $pelapor3, 'at' => $now->copy()->subDays(2)],
            ['status' => Report::STATUS_DITOLAK, 'note' => "Digabung ke laporan #{$dupPair1Main->id}", 'by' => $petugas, 'at' => $now->copy()->subDays(2)->addHours(3)],
        ]);

        // 13 laporan lain dengan variasi lengkap kategori, prioritas, dan status
        $otherReports = [
            [
                'user' => $pelapor1,
                'room' => 'Ruang Kuliah 102',
                'title' => 'Lampu LED barisan belakang padam',
                'description' => 'Tiga titik lampu di bagian belakang Ruang 102 mati sehingga pencahayaan kurang saat kuliah sore.',
                'category' => Report::CATEGORY_LISTRIK,
                'priority' => Report::PRIORITY_SEDANG,
                'status' => Report::STATUS_BARU,
                'days_ago' => 4,
                'note' => null,
            ],
            [
                'user' => $pelapor2,
                'room' => 'Lab Jaringan Komputer',
                'title' => 'Koneksi Wi-Fi dan port LAN meja 5 terputus',
                'description' => 'Akses internet dan jaringan lokal di rak praktikum baris kedua tidak mendapatkan alamat IP.',
                'category' => Report::CATEGORY_JARINGAN,
                'priority' => Report::PRIORITY_TINGGI,
                'status' => Report::STATUS_DIPROSES,
                'days_ago' => 5,
                'note' => 'Sedang dilakukan pengecekan switch distribusi lantai 2.',
            ],
            [
                'user' => $pelapor3,
                'room' => 'Ruang Kuliah 201',
                'title' => 'Lima kursi kuliah baut sandarannya lepas',
                'description' => 'Beberapa kursi mahasiswa di sisi jendela goyah dan berisiko patah bila diduduki.',
                'category' => Report::CATEGORY_FURNITUR,
                'priority' => Report::PRIORITY_RENDAH,
                'status' => Report::STATUS_DIVERIFIKASI,
                'days_ago' => 2,
                'note' => 'Laporan telah diverifikasi petugas sarpras dan dijadwalkan perbaikan.',
            ],
            [
                'user' => $pelapor1,
                'room' => 'Toilet Lantai 1',
                'title' => 'Keran wastafel bocor terus-menerus',
                'description' => 'Keran air di bilik kanan tidak bisa menutup rapat sehingga air terbuang dan lantai licin.',
                'category' => Report::CATEGORY_AIR,
                'priority' => Report::PRIORITY_TINGGI,
                'status' => Report::STATUS_SELESAI,
                'days_ago' => 10,
                'note' => 'Katup keran telah diganti dengan unit baru dan tidak bocor lagi.',
            ],
            [
                'user' => $pelapor2,
                'room' => 'Ruang Seminar',
                'title' => 'Stop kontak podium tidak mengalirkan listrik',
                'description' => 'Terminal listrik di meja pembicara mati sehingga adaptor laptop tidak mendapat daya.',
                'category' => Report::CATEGORY_LISTRIK,
                'priority' => Report::PRIORITY_TINGGI,
                'status' => Report::STATUS_SELESAI,
                'days_ago' => 12,
                'note' => 'MCB panel ruang seminar sudah direset dan kabel terminal diperbaiki.',
            ],
            [
                'user' => $pelapor3,
                'room' => 'Lab Basis Data',
                'title' => 'Meja komputer baris 3 engsel laci patah',
                'description' => 'Dudukan keyboard di meja nomor 12 miring dan sulit ditarik keluar.',
                'category' => Report::CATEGORY_FURNITUR,
                'priority' => Report::PRIORITY_RENDAH,
                'status' => Report::STATUS_DIPROSES,
                'days_ago' => 6,
                'note' => 'Menunggu pengadaan rel laci dari bagian perlengkapan.',
            ],
            [
                'user' => $pelapor1,
                'room' => 'Ruang Kuliah 202',
                'title' => 'Papan tulis kaca retak di bagian sudut',
                'description' => 'Terdapat retakan sekitar 15 cm di pojok kanan bawah papan tulis.',
                'category' => Report::CATEGORY_LAINNYA,
                'priority' => Report::PRIORITY_RENDAH,
                'status' => Report::STATUS_DITOLAK,
                'days_ago' => 9,
                'note' => 'Setelah dicek, hanya bekas stiker lama dan bukan retakan kaca; sudah dibersihkan.',
            ],
            [
                'user' => $pelapor2,
                'room' => 'Koridor Lantai 2',
                'title' => 'Lampu darurat tangga timur mati',
                'description' => 'Lampu penerangan di dekat tangga darurat lantai 2 padam sejak dua malam terakhir.',
                'category' => Report::CATEGORY_LISTRIK,
                'priority' => Report::PRIORITY_SEDANG,
                'status' => Report::STATUS_SELESAI,
                'days_ago' => 14,
                'note' => 'Bohlam LED dan driver telah diganti.',
            ],
            [
                'user' => $pelapor3,
                'room' => 'Lab Basis Data',
                'title' => 'Kabel UTP switch utama longgar',
                'description' => 'Koneksi intranet laboratorium sering putus-nyambung saat seluruh komputer dinyalakan.',
                'category' => Report::CATEGORY_JARINGAN,
                'priority' => Report::PRIORITY_SEDANG,
                'status' => Report::STATUS_SELESAI,
                'days_ago' => 8,
                'note' => 'Konektor RJ45 telah di-crimping ulang dan diuji stabil.',
            ],
            [
                'user' => $pelapor1,
                'room' => 'Ruang Seminar',
                'title' => 'Remote dan unit AC tengah tidak merespons',
                'description' => 'AC tengah di Ruang Seminar tidak mau menyala meskipun baterai remote sudah diganti.',
                'category' => Report::CATEGORY_AC,
                'priority' => Report::PRIORITY_SEDANG,
                'status' => Report::STATUS_SELESAI,
                'days_ago' => 15,
                'note' => 'Sensor penerima inframerah pada unit indoor telah dibersihkan dan berfungsi normal.',
            ],
            [
                'user' => $pelapor2,
                'room' => 'Ruang Kuliah 202',
                'title' => 'Kabel VGA/HDMI dinding proyektor putus',
                'description' => 'Ujung konektor HDMI di kotak dinding bengkok sehingga tidak bisa masuk ke laptop.',
                'category' => Report::CATEGORY_PROYEKTOR,
                'priority' => Report::PRIORITY_TINGGI,
                'status' => Report::STATUS_DIPROSES,
                'days_ago' => 3,
                'note' => 'Kabel pengganti sepanjang 10 meter sedang disiapkan teknisi.',
            ],
            [
                'user' => $pelapor3,
                'room' => 'Toilet Lantai 1',
                'title' => 'Saluran pembuangan air mampet',
                'description' => 'Air menggenang di area cuci tangan karena saringan pembuangan tersumbat.',
                'category' => Report::CATEGORY_AIR,
                'priority' => Report::PRIORITY_SEDANG,
                'status' => Report::STATUS_BARU,
                'days_ago' => 1,
                'note' => null,
            ],
            [
                'user' => $pelapor1,
                'room' => 'Koridor Lantai 2',
                'title' => 'Pintu kaca akses koridor engsel berbunyi keras',
                'description' => 'Door closer pintu utama koridor lantai 2 menutup terlalu cepat dan berbunyi keras.',
                'category' => Report::CATEGORY_LAINNYA,
                'priority' => Report::PRIORITY_RENDAH,
                'status' => Report::STATUS_BARU,
                'days_ago' => 5,
                'note' => null,
            ],
        ];

        foreach ($otherReports as $item) {
            $createdAt = $now->copy()->subDays($item['days_ago']);
            $history = [
                [
                    'status' => Report::STATUS_BARU,
                    'note' => 'Laporan dibuat oleh pelapor.',
                    'by' => $item['user'],
                    'at' => $createdAt,
                ],
            ];

            if ($item['status'] === Report::STATUS_DIVERIFIKASI) {
                $history[] = [
                    'status' => Report::STATUS_DIVERIFIKASI,
                    'note' => $item['note'] ?? 'Laporan telah diverifikasi oleh petugas.',
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(2),
                ];
            } elseif ($item['status'] === Report::STATUS_DIPROSES) {
                $history[] = [
                    'status' => Report::STATUS_DIVERIFIKASI,
                    'note' => 'Laporan valid dan telah diverifikasi petugas.',
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(2),
                ];
                $history[] = [
                    'status' => Report::STATUS_DIPROSES,
                    'note' => $item['note'],
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(4),
                ];
            } elseif ($item['status'] === Report::STATUS_SELESAI) {
                $history[] = [
                    'status' => Report::STATUS_DIVERIFIKASI,
                    'note' => 'Laporan diverifikasi dan diteruskan ke teknisi.',
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(2),
                ];
                $history[] = [
                    'status' => Report::STATUS_DIPROSES,
                    'note' => 'Teknisi mulai melakukan perbaikan di lokasi.',
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(5),
                ];
                $history[] = [
                    'status' => Report::STATUS_SELESAI,
                    'note' => $item['note'],
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addDay(),
                ];
            } elseif ($item['status'] === Report::STATUS_DITOLAK) {
                $history[] = [
                    'status' => Report::STATUS_DITOLAK,
                    'note' => $item['note'],
                    'by' => $petugas,
                    'at' => $createdAt->copy()->addHours(5),
                ];
            }

            $this->createReportWithHistory([
                'user_id' => $item['user']->id,
                'location_id' => $locations[$item['room']]->id,
                'title' => $item['title'],
                'description' => $item['description'],
                'category' => $item['category'],
                'priority' => $item['priority'],
                'status' => $item['status'],
                'created_at' => $createdAt,
            ], $petugas, $history);
        }
    }

    /**
     * Membuat satu laporan beserta seluruh baris riwayatnya.
     *
     * @param  array<string, mixed>  $attributes
     * @param  array<int, array<string, mixed>>  $history
     */
    private function createReportWithHistory(array $attributes, User $petugas, array $history): Report
    {
        $createdAt = $attributes['created_at'] ?? now();
        $lastAt = end($history)['at'] ?? $createdAt;

        $report = new Report([
            'user_id' => $attributes['user_id'],
            'location_id' => $attributes['location_id'],
            'title' => $attributes['title'],
            'description' => $attributes['description'],
            'category' => $attributes['category'],
            'priority' => $attributes['priority'],
            'status' => $attributes['status'],
            'duplicate_of' => $attributes['duplicate_of'] ?? null,
        ]);
        $report->created_at = $createdAt;
        $report->updated_at = $lastAt;
        $report->save();

        foreach ($history as $entry) {
            $update = new ReportUpdate([
                'report_id' => $report->id,
                'user_id' => ($entry['by'] ?? $petugas)->id,
                'status' => $entry['status'],
                'note' => $entry['note'] ?? null,
            ]);
            $update->created_at = $entry['at'] ?? $createdAt;
            $update->updated_at = $entry['at'] ?? $createdAt;
            $update->save();
        }

        return $report;
    }
}
