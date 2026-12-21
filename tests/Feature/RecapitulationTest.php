<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapitulationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_dilarang_mengakses_rekapitulasi_dan_ekspor_csv(): void
    {
        $pelapor = User::factory()->pelapor()->create();

        $this->actingAs($pelapor)->get(route('recapitulation.index'))->assertForbidden();
        $this->actingAs($pelapor)->get(route('recapitulation.export'))->assertForbidden();
    }

    public function test_petugas_dapat_melihat_rekapitulasi_dan_mengunduh_csv_terfilter(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create([
            'building' => 'Gedung Fakultas Teknik',
            'room' => 'Ruang Kuliah 101',
        ]);

        Report::factory()->selesai()->create([
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
            'title' => 'Proyektor Ruang 101 selesai diperbaiki',
            'category' => Report::CATEGORY_PROYEKTOR,
        ]);

        Report::factory()->create([
            'user_id' => $pelapor->id,
            'location_id' => $location->id,
            'title' => 'Stop kontak Ruang 101 rusak',
            'category' => Report::CATEGORY_LISTRIK,
            'status' => Report::STATUS_BARU,
        ]);

        $this->actingAs($petugas)
            ->get(route('recapitulation.index'))
            ->assertOk()
            ->assertSee('Rekapitulasi Data Kerusakan Fasilitas')
            ->assertSee('Proyektor Ruang 101 selesai diperbaiki')
            ->assertSee('Stop kontak Ruang 101 rusak');

        $csvResponse = $this->actingAs($petugas)
            ->get(route('recapitulation.export', ['category' => Report::CATEGORY_PROYEKTOR]));

        $csvResponse->assertOk();
        $csvResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $csvResponse->streamedContent();
        $this->assertStringContainsString('Proyektor Ruang 101 selesai diperbaiki', $content);
        $this->assertStringNotContainsString('Stop kontak Ruang 101 rusak', $content);
    }
}
