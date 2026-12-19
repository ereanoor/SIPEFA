<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_dapat_menambah_mengubah_dan_menghapus_lokasi_kosong(): void
    {
        $petugas = User::factory()->petugas()->create();

        // Create
        $storeResponse = $this->actingAs($petugas)->post(route('locations.store'), [
            'building' => 'Gedung Fakultas Teknik',
            'room' => 'Lab Multimedia',
        ]);

        $storeResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', [
            'building' => 'Gedung Fakultas Teknik',
            'room' => 'Lab Multimedia',
        ]);

        $location = Location::where('room', 'Lab Multimedia')->firstOrFail();

        // Update
        $updateResponse = $this->actingAs($petugas)->put(route('locations.update', $location), [
            'building' => 'Gedung Fakultas Teknik',
            'room' => 'Lab Multimedia Terpadu',
        ]);

        $updateResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'room' => 'Lab Multimedia Terpadu',
        ]);

        // Delete
        $deleteResponse = $this->actingAs($petugas)->delete(route('locations.destroy', $location));
        $deleteResponse->assertRedirect(route('locations.index'));
        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_kombinasi_gedung_dan_ruangan_duplikat_ditolak_validasi(): void
    {
        $petugas = User::factory()->petugas()->create();
        Location::factory()->create([
            'building' => 'Gedung Dekanat Teknik',
            'room' => 'Ruang Rapat Utama',
        ]);

        $response = $this->actingAs($petugas)
            ->from(route('locations.create'))
            ->post(route('locations.store'), [
                'building' => 'Gedung Dekanat Teknik',
                'room' => 'Ruang Rapat Utama',
            ]);

        $response->assertRedirect(route('locations.create'));
        $response->assertSessionHasErrors('room');
    }

    public function test_lokasi_yang_masih_memiliki_laporan_tidak_dapat_dihapus(): void
    {
        $petugas = User::factory()->petugas()->create();
        $location = Location::factory()->create();
        Report::factory()->create(['location_id' => $location->id]);

        $response = $this->actingAs($petugas)->delete(route('locations.destroy', $location));

        $response->assertRedirect(route('locations.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('locations', ['id' => $location->id]);
    }
}
