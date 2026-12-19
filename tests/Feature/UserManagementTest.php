<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_dilarang_mengakses_manajemen_akun_mendapat_403(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $target = User::factory()->pelapor()->create();

        $this->actingAs($pelapor)->get(route('users.index'))->assertForbidden();
        $this->actingAs($pelapor)->get(route('users.create'))->assertForbidden();
        $this->actingAs($pelapor)->post(route('users.store'), [
            'name' => 'Akun Baru',
            'email' => 'akunbaru@example.test',
            'role' => User::ROLE_PELAPOR,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($pelapor)->delete(route('users.destroy', $target))->assertForbidden();
    }

    public function test_petugas_dapat_menambah_mengubah_dan_menghapus_akun_tanpa_laporan(): void
    {
        $petugas = User::factory()->petugas()->create();

        // Create
        $storeResponse = $this->actingAs($petugas)->post(route('users.store'), [
            'name' => 'Dosen Informatika',
            'email' => 'dosen.if@example.test',
            'role' => User::ROLE_PELAPOR,
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ]);

        $storeResponse->assertRedirect(route('users.index'));
        $storeResponse->assertSessionHas('success');

        $created = User::where('email', 'dosen.if@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_PELAPOR, $created->role);
        $this->assertTrue(Hash::check('rahasia12345', $created->password));

        // Update tanpa mengubah password
        $updateResponse = $this->actingAs($petugas)->put(route('users.update', $created), [
            'name' => 'Dosen Informatika Baru',
            'email' => 'dosen.if@example.test',
            'role' => User::ROLE_PETUGAS,
            'password' => '',
            'password_confirmation' => '',
        ]);

        $updateResponse->assertRedirect(route('users.index'));
        $created->refresh();
        $this->assertSame('Dosen Informatika Baru', $created->name);
        $this->assertSame(User::ROLE_PETUGAS, $created->role);
        $this->assertTrue(Hash::check('rahasia12345', $created->password));

        // Delete akun yang belum memiliki riwayat
        $deleteResponse = $this->actingAs($petugas)->delete(route('users.destroy', $created));
        $deleteResponse->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_petugas_tidak_bisa_menghapus_atau_menurunkan_peran_akun_sendiri(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)->delete(route('users.destroy', $petugas))->assertForbidden();

        $response = $this->actingAs($petugas)
            ->from(route('users.edit', $petugas))
            ->put(route('users.update', $petugas), [
                'name' => $petugas->name,
                'email' => $petugas->email,
                'role' => User::ROLE_PELAPOR,
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('users.edit', $petugas));
        $response->assertSessionHasErrors('role');
        $this->assertDatabaseHas('users', [
            'id' => $petugas->id,
            'role' => User::ROLE_PETUGAS,
        ]);
    }

    public function test_akun_yang_memiliki_laporan_tidak_dapat_dihapus(): void
    {
        $petugas = User::factory()->petugas()->create();
        $pelapor = User::factory()->pelapor()->create();
        Report::factory()->create(['user_id' => $pelapor->id]);

        $response = $this->actingAs($petugas)->delete(route('users.destroy', $pelapor));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $pelapor->id]);
    }

    public function test_email_duplikat_ditolak_validasi(): void
    {
        $petugas = User::factory()->petugas()->create();
        User::factory()->create(['email' => 'sama@example.test']);

        $response = $this->actingAs($petugas)
            ->from(route('users.create'))
            ->post(route('users.store'), [
                'name' => 'Pengguna Lain',
                'email' => 'sama@example.test',
                'role' => User::ROLE_PELAPOR,
                'password' => 'rahasia12345',
                'password_confirmation' => 'rahasia12345',
            ]);

        $response->assertRedirect(route('users.create'));
        $response->assertSessionHasErrors('email');
    }
}
