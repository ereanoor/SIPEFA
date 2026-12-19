<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DuplicateReportDetectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_duplikat_lokasi_dan_kategori_sama_dalam_7_hari_terdeteksi_dan_peringatan_muncul(): void
    {
        $pelapor1 = User::factory()->pelapor()->create();
        $pelapor2 = User::factory()->pelapor()->create();
        $location = Location::factory()->create([
            'building' => 'Gedung Fakultas Teknik',
            'room' => 'Ruang Kuliah 101',
        ]);

        $existing = Report::factory()->create([
            'user_id' => $pelapor1->id,
            'location_id' => $location->id,
            'title' => 'AC Ruang 101 tidak dingin sejak pagi',
            'category' => Report::CATEGORY_AC,
            'status' => Report::STATUS_DIPROSES,
            'created_at' => now()->subDays(2),
        ]);

        // Cek endpoint real-time JSON saat pelapor mengisi form
        $jsonResponse = $this->actingAs($pelapor2)->getJson(route('reports.check-duplicates', [
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
        ]));

        $jsonResponse->assertOk()
            ->assertJsonCount(1, 'matches')
            ->assertJsonPath('matches.0.id', $existing->id)
            ->assertJsonPath('matches.0.title', 'AC Ruang 101 tidak dingin sejak pagi');

        // Submit form tanpa force_submit -> kembali ke form dengan peringatan
        $submitResponse = $this->actingAs($pelapor2)->post(route('reports.store'), [
            'title' => 'Pendingin ruangan 101 mati',
            'description' => 'AC di bagian depan Ruang Kuliah 101 mati total saat perkuliahan.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
        ]);

        $submitResponse->assertRedirect(route('reports.create'));
        $submitResponse->assertSessionHas('duplicate_warning', true);
        $submitResponse->assertSessionHas('duplicate_candidates');

        // Pastikan laporan baru belum tersimpan sebelum konfirmasi
        $this->assertDatabaseCount('reports', 1);

        // Pastikan halaman create menampilkan teks peringatan & tombol pilihan
        $pageResponse = $this->actingAs($pelapor2)
            ->withSession([
                'duplicate_warning' => true,
                'duplicate_candidates' => session('duplicate_candidates'),
            ])
            ->get(route('reports.create'));

        $pageResponse->assertOk()
            ->assertSee('Laporan serupa sudah ada')
            ->assertSee('AC Ruang 101 tidak dingin sejak pagi')
            ->assertSee('Tetap kirim laporan')
            ->assertSee('Batal');
    }

    public function test_pelapor_dapat_tetap_mengirim_laporan_setelah_peringatan_duplikat(): void
    {
        $pelapor1 = User::factory()->pelapor()->create();
        $pelapor2 = User::factory()->pelapor()->create();
        $location = Location::factory()->create();

        Report::factory()->create([
            'user_id' => $pelapor1->id,
            'location_id' => $location->id,
            'category' => Report::CATEGORY_PROYEKTOR,
            'status' => Report::STATUS_BARU,
            'created_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($pelapor2)->post(route('reports.store'), [
            'title' => 'Proyektor cadangan juga bermasalah',
            'description' => 'Lensa proyektor sisi kiri buram dan berkedip merah.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_PROYEKTOR,
            'priority' => Report::PRIORITY_SEDANG,
            'force_submit' => '1',
        ]);

        $this->assertDatabaseCount('reports', 2);
        $newReport = Report::latest('id')->first();
        $response->assertRedirect(route('reports.show', $newReport));
    }

    public function test_laporan_lebih_dari_7_hari_atau_sudah_selesai_tidak_memicu_peringatan_duplikat(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();

        // Laporan aktif tapi lebih dari 7 hari lalu
        Report::factory()->create([
            'location_id' => $location->id,
            'category' => Report::CATEGORY_LISTRIK,
            'status' => Report::STATUS_BARU,
            'created_at' => now()->subDays(10),
        ]);

        // Laporan dalam 7 hari tapi sudah selesai
        Report::factory()->selesai()->create([
            'location_id' => $location->id,
            'category' => Report::CATEGORY_LISTRIK,
            'created_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($pelapor)->post(route('reports.store'), [
            'title' => 'Lampu ruang kuliah padam kembali',
            'description' => 'Dua titik lampu di dekat papan tulis padam sejak pagi tadi.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_LISTRIK,
            'priority' => Report::PRIORITY_SEDANG,
        ]);

        $this->assertDatabaseCount('reports', 3);
        $created = Report::latest('id')->first();
        $response->assertRedirect(route('reports.show', $created));
        $response->assertSessionMissing('duplicate_warning');
    }

    public function test_petugas_menandai_laporan_sebagai_duplikat_mengubah_status_ditolak_dan_mencatat_riwayat(): void
    {
        $petugas = User::factory()->petugas()->create();
        $location = Location::factory()->create();

        $primaryReport = Report::factory()->diproses()->create([
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
        ]);
        $duplicateReport = Report::factory()->create([
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'status' => Report::STATUS_BARU,
        ]);

        $response = $this->actingAs($petugas)->patch(route('reports.duplicate.mark', $duplicateReport), [
            'duplicate_of' => $primaryReport->id,
        ]);

        $response->assertRedirect(route('reports.show', $duplicateReport));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'id' => $duplicateReport->id,
            'duplicate_of' => $primaryReport->id,
            'status' => Report::STATUS_DITOLAK,
        ]);

        $this->assertDatabaseHas('report_updates', [
            'report_id' => $duplicateReport->id,
            'user_id' => $petugas->id,
            'status' => Report::STATUS_DITOLAK,
            'note' => "Digabung ke laporan #{$primaryReport->id}",
        ]);
    }
}
