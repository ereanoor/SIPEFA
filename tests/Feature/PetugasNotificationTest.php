<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_membuat_laporan_baru_mengirim_notifikasi_ke_petugas(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        $location = Location::factory()->create();

        $this->actingAs($pelapor)->post(route('reports.store'), [
            'title' => 'Proyektor Lab 1 mati mendadak',
            'description' => 'Lampu proyektor mati setelah 5 menit digunakan kuliah.',
            'location_id' => $location->id,
            'category' => Report::CATEGORY_PROYEKTOR,
            'priority' => Report::PRIORITY_TINGGI,
        ])->assertRedirect();

        $this->assertSame(1, $petugas->unreadNotifications()->count());
        $notification = $petugas->unreadNotifications()->first();

        $this->assertSame('laporan_baru', $notification->data['kind']);
        $this->assertStringContainsString('Proyektor Lab 1 mati mendadak', $notification->data['title']);
    }

    public function test_pelapor_mengirim_chat_ke_petugas_masuk_ke_notifikasi(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        $report = Report::factory()->create(['user_id' => $pelapor->id]);

        $response = $this->actingAs($pelapor)->post(route('contact-petugas.store'), [
            'channel' => 'chat',
            'report_id' => $report->id,
            'subject' => 'Mohon segera dicek ruang praktikum',
            'message' => 'Kelas praktikum akan dimulai 30 menit lagi dan proyektor masih mati.',
        ]);

        $response->assertRedirect(route('contact-petugas.create'));
        $response->assertSessionHas('success');

        $this->assertSame(1, $petugas->unreadNotifications()->count());
        $notification = $petugas->unreadNotifications()->first();

        $this->assertSame('chat', $notification->data['kind']);
        $this->assertSame('chat', $notification->data['channel']);
        $this->assertSame($report->id, $notification->data['report_id']);
    }

    public function test_pelapor_mengirim_permintaan_telepon_wajib_nomor_dan_masuk_ke_notifikasi(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();

        // Tanpa nomor telepon -> ditolak validasi
        $invalid = $this->actingAs($pelapor)
            ->from(route('contact-petugas.create'))
            ->post(route('contact-petugas.store'), [
                'channel' => 'telepon',
                'phone' => '',
                'subject' => 'Butuh koordinasi cepat via telepon',
                'message' => 'Mohon hubungi saya terkait panel listrik yang mengeluarkan bunyi.',
            ]);

        $invalid->assertRedirect(route('contact-petugas.create'));
        $invalid->assertSessionHasErrors('phone');
        $this->assertSame(0, $petugas->unreadNotifications()->count());

        // Dengan nomor telepon valid -> masuk notifikasi petugas
        $valid = $this->actingAs($pelapor)->post(route('contact-petugas.store'), [
            'channel' => 'telepon',
            'phone' => '081234567890',
            'subject' => 'Butuh koordinasi cepat via telepon',
            'message' => 'Mohon hubungi saya terkait panel listrik yang mengeluarkan bunyi.',
        ]);

        $valid->assertRedirect(route('contact-petugas.create'));
        $this->assertSame(1, $petugas->unreadNotifications()->count());

        $notification = $petugas->unreadNotifications()->first();
        $this->assertSame('telepon', $notification->data['kind']);
        $this->assertSame('081234567890', $notification->data['phone']);
    }

    public function test_pelapor_dilarang_mengakses_pusat_notifikasi_petugas(): void
    {
        $pelapor = User::factory()->pelapor()->create();

        $this->actingAs($pelapor)->get(route('notifications.index'))->assertForbidden();
        $this->actingAs($pelapor)->getJson(route('notifications.unread-count'))->assertForbidden();
        $this->actingAs($pelapor)->patch(route('notifications.read-all'))->assertForbidden();
    }

    public function test_petugas_dapat_membaca_dan_menandai_notifikasi_sudah_dibaca(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();

        $this->actingAs($pelapor)->post(route('contact-petugas.store'), [
            'channel' => 'chat',
            'subject' => 'Pesan uji notifikasi satu',
            'message' => 'Pesan pertama untuk pengujian tanda dibaca oleh petugas.',
        ]);

        $this->actingAs($pelapor)->post(route('contact-petugas.store'), [
            'channel' => 'telepon',
            'phone' => '081299988877',
            'subject' => 'Pesan uji notifikasi dua',
            'message' => 'Pesan kedua untuk pengujian tanda semua dibaca oleh petugas.',
        ]);

        $this->actingAs($petugas)
            ->getJson(route('notifications.unread-count'))
            ->assertOk()
            ->assertJsonPath('unread_count', 2)
            ->assertJsonCount(2, 'items');

        $firstId = $petugas->unreadNotifications()->first()->id;

        $this->actingAs($petugas)
            ->patch(route('notifications.read', $firstId))
            ->assertRedirect(route('notifications.index'));

        $this->assertSame(1, $petugas->fresh()->unreadNotifications()->count());

        $this->actingAs($petugas)
            ->patch(route('notifications.read-all'))
            ->assertRedirect(route('notifications.index'));

        $this->assertSame(0, $petugas->fresh()->unreadNotifications()->count());
    }
}
