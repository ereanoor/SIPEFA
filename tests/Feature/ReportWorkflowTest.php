<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_membuat_laporan_valid_tersimpan_dengan_status_baru_dan_riwayat_awal(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();

        $response = $this->actingAs($pelapor)->post(route('reports.store'), [
            'title' => 'AC Ruang Kuliah 101 mati total',
            'description' => 'Unit AC di ruang kuliah 101 tidak menyala sejak kuliah pagi dimulai.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
        ]);

        $report = Report::first();

        $this->assertNotNull($report);
        $response->assertRedirect(route('reports.show', $report));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
            'title' => 'AC Ruang Kuliah 101 mati total',
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
            'status' => Report::STATUS_BARU,
        ]);

        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'user_id' => $pelapor->id,
            'status' => Report::STATUS_BARU,
        ]);
    }

    public function test_petugas_mengubah_status_ke_diproses_dan_riwayat_tercatat(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        $report = Report::factory()->create([
            'user_id' => $pelapor->id,
            'status' => Report::STATUS_BARU,
            'priority' => Report::PRIORITY_SEDANG,
        ]);

        $response = $this->actingAs($petugas)->patch(route('reports.status.update', $report), [
            'status' => Report::STATUS_DIPROSES,
            'priority' => Report::PRIORITY_TINGGI,
            'note' => 'Teknisi sedang memeriksa panel listrik.',
        ]);

        $response->assertRedirect(route('reports.show', $report));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_DIPROSES,
            'priority' => Report::PRIORITY_TINGGI,
        ]);

        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'user_id' => $petugas->id,
            'status' => Report::STATUS_DIPROSES,
            'note' => 'Teknisi sedang memeriksa panel listrik.',
        ]);
    }

    public function test_judul_atau_lokasi_kosong_ditolak_dengan_pesan_validasi(): void
    {
        $pelapor = User::factory()->pelapor()->create();

        $response = $this->actingAs($pelapor)
            ->from(route('reports.create'))
            ->post(route('reports.store'), [
                'title' => '',
                'description' => 'Singkat',
                'location_id' => '',
                'category' => 'invalid_cat',
                'priority' => Report::PRIORITY_SEDANG,
            ]);

        $response->assertRedirect(route('reports.create'));
        $response->assertSessionHasErrors([
            'title',
            'description',
            'location_id',
            'category',
        ]);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_pelapor_mengakses_halaman_atau_aksi_khusus_petugas_mendapat_403(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $report = Report::factory()->create(['user_id' => $pelapor->id]);

        $this->actingAs($pelapor)->get(route('locations.index'))->assertForbidden();
        $this->actingAs($pelapor)->post(route('locations.store'), [
            'building' => 'Gedung FT',
            'room' => 'Ruang 999',
        ])->assertForbidden();

        $this->actingAs($pelapor)->patch(route('reports.status.update', $report), [
            'status' => Report::STATUS_DIPROSES,
            'priority' => Report::PRIORITY_TINGGI,
        ])->assertForbidden();

        $otherReport = Report::factory()->create();
        $this->actingAs($pelapor)->patch(route('reports.duplicate.mark', $report), [
            'duplicate_of' => $otherReport->id,
        ])->assertForbidden();
    }

    public function test_pengguna_belum_login_diarahkan_ke_halaman_login(): void
    {
        $report = Report::factory()->create();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
        $this->get(route('reports.create'))->assertRedirect(route('login'));
        $this->post(route('reports.store'), [])->assertRedirect(route('login'));
        $this->get(route('reports.show', $report))->assertRedirect(route('login'));
        $this->get(route('locations.index'))->assertRedirect(route('login'));
    }

    public function test_pelapor_tidak_bisa_melihat_mengubah_atau_membatalkan_laporan_milik_orang_lain(): void
    {
        $pelaporA = User::factory()->pelapor()->create();
        $pelaporB = User::factory()->pelapor()->create();
        $location = Location::factory()->create();

        $reportMilikB = Report::factory()->create([
            'user_id' => $pelaporB->id,
            'location_id' => $location->id,
            'status' => Report::STATUS_BARU,
        ]);

        $this->actingAs($pelaporA)->get(route('reports.show', $reportMilikB))->assertForbidden();
        $this->actingAs($pelaporA)->get(route('reports.edit', $reportMilikB))->assertForbidden();

        $this->actingAs($pelaporA)->put(route('reports.update', $reportMilikB), [
            'title' => 'Judul diubah pihak lain',
            'description' => 'Deskripsi percobaan ubah oleh pelapor lain.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_LISTRIK,
            'priority' => Report::PRIORITY_RENDAH,
        ])->assertForbidden();

        $this->actingAs($pelaporA)->delete(route('reports.destroy', $reportMilikB))->assertForbidden();

        $this->assertDatabaseHas('reports', [
            'id' => $reportMilikB->id,
            'title' => $reportMilikB->title,
        ]);
    }

    public function test_laporan_berstatus_selesai_tidak_bisa_diedit_atau_dibatalkan_pelapor(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();
        $reportSelesai = Report::factory()->selesai()->create([
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
        ]);

        $this->actingAs($pelapor)->get(route('reports.edit', $reportSelesai))->assertForbidden();

        $this->actingAs($pelapor)->put(route('reports.update', $reportSelesai), [
            'title' => 'Coba ubah laporan selesai',
            'description' => 'Deskripsi perubahan yang seharusnya ditolak sistem.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_SEDANG,
        ])->assertForbidden();

        $this->actingAs($pelapor)->delete(route('reports.destroy', $reportSelesai))->assertForbidden();

        $this->assertDatabaseHas('reports', [
            'id' => $reportSelesai->id,
            'status' => Report::STATUS_SELESAI,
        ]);
    }

    public function test_transisi_status_tidak_boleh_mundur_dari_selesai(): void
    {
        $petugas = User::factory()->petugas()->create();
        $reportSelesai = Report::factory()->selesai()->create();

        $response = $this->actingAs($petugas)
            ->from(route('reports.show', $reportSelesai))
            ->patch(route('reports.status.update', $reportSelesai), [
                'status' => Report::STATUS_DIPROSES,
                'priority' => Report::PRIORITY_TINGGI,
                'note' => 'Coba mundurkan status.',
            ]);

        $response->assertRedirect(route('reports.show', $reportSelesai));
        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('reports', [
            'id' => $reportSelesai->id,
            'status' => Report::STATUS_SELESAI,
        ]);
    }

    public function test_pelapor_dapat_mengedit_dan_membatalkan_laporan_sendiri_selama_berstatus_baru(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();
        $report = Report::factory()->create([
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
            'status' => Report::STATUS_BARU,
        ]);

        $updateResponse = $this->actingAs($pelapor)->put(route('reports.update', $report), [
            'title' => 'Judul laporan diperbarui pelapor',
            'description' => 'Deskripsi laporan diperbarui selama status masih baru.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_PROYEKTOR,
            'priority' => Report::PRIORITY_TINGGI,
        ]);

        $updateResponse->assertRedirect(route('reports.show', $report));
        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'title' => 'Judul laporan diperbarui pelapor',
        ]);

        $deleteResponse = $this->actingAs($pelapor)->delete(route('reports.destroy', $report));
        $deleteResponse->assertRedirect(route('reports.index'));
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        $this->assertSame(0, ReportUpdate::where('report_id', $report->id)->count());
    }

    public function test_pelapor_dapat_mengunggah_mengganti_dan_menghapus_bukti_foto_laporan(): void
    {
        Storage::fake('public');

        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();
        $photo = UploadedFile::fake()->image('kerusakan-ac.jpg', 640, 480);

        $storeResponse = $this->actingAs($pelapor)->post(route('reports.store'), [
            'title' => 'AC bocor menetes ke meja dosen',
            'description' => 'Air menetes dari unit indoor AC sebelah kiri.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
            'photo' => $photo,
        ]);

        $report = Report::firstOrFail();
        $storeResponse->assertRedirect(route('reports.show', $report));
        $this->assertNotNull($report->photo_path);
        Storage::disk('public')->assertExists($report->photo_path);

        $oldPath = $report->photo_path;
        $replacementPhoto = UploadedFile::fake()->image('kerusakan-baru.png', 800, 600);

        $this->actingAs($pelapor)->put(route('reports.update', $report), [
            'title' => 'AC bocor menetes deras ke meja',
            'description' => 'Air menetes makin deras setelah 15 menit AC dinyalakan.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_AC,
            'priority' => Report::PRIORITY_TINGGI,
            'photo' => $replacementPhoto,
        ])->assertRedirect(route('reports.show', $report));

        $report->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($report->photo_path);

        $newPath = $report->photo_path;
        $this->actingAs($pelapor)->delete(route('reports.destroy', $report))
            ->assertRedirect(route('reports.index'));

        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_petugas_dapat_memverifikasi_laporan_dan_tidak_bisa_mundur_dari_diverifikasi_ke_baru(): void
    {
        $petugas = User::factory()->petugas()->create();
        $report = Report::factory()->create([
            'status' => Report::STATUS_BARU,
            'priority' => Report::PRIORITY_SEDANG,
        ]);

        $this->actingAs($petugas)
            ->patch(route('reports.status.update', $report), [
                'status' => Report::STATUS_DIVERIFIKASI,
                'priority' => Report::PRIORITY_TINGGI,
                'note' => 'Kerusakan terverifikasi valid di lokasi.',
            ])
            ->assertRedirect(route('reports.show', $report));

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_DIVERIFIKASI,
        ]);

        $this->actingAs($petugas)
            ->from(route('reports.show', $report))
            ->patch(route('reports.status.update', $report), [
                'status' => Report::STATUS_BARU,
                'priority' => Report::PRIORITY_TINGGI,
                'note' => 'Coba mundur ke baru.',
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => Report::STATUS_DIVERIFIKASI,
        ]);
    }
}
