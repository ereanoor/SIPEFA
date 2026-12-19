<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Membuat 1 akun petugas dan 3 akun pelapor sintetis.
     */
    public function run(): void
    {
        $rawPassword = config('sipefa.seed_password');

        if (blank($rawPassword)) {
            $rawPassword = Str::password(12);
            $this->command?->warn(
                "SIPEFA_SEED_PASSWORD belum diisi di .env. Kata sandi acak sementara untuk akun seeder: {$rawPassword}"
            );
        }

        $hashedPassword = Hash::make($rawPassword);

        $accounts = [
            [
                'name' => 'Petugas Sarpras FT',
                'email' => 'petugas@example.test',
                'role' => User::ROLE_PETUGAS,
            ],
            [
                'name' => 'Pelapor Satu',
                'email' => 'pelapor1@example.test',
                'role' => User::ROLE_PELAPOR,
            ],
            [
                'name' => 'Pelapor Dua',
                'email' => 'pelapor2@example.test',
                'role' => User::ROLE_PELAPOR,
            ],
            [
                'name' => 'Pelapor Tiga',
                'email' => 'pelapor3@example.test',
                'role' => User::ROLE_PELAPOR,
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => $hashedPassword,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
