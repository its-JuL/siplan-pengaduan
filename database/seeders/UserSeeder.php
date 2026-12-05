<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Akun demo (data fiktif). Semua password: "password". */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Administrator Sistem', 'admin@pengaduan.test', UserRole::Admin, '081200000001'],
            ['Budi Santoso', 'petugas1@pengaduan.test', UserRole::Petugas, '081200000011'],
            ['Siti Rahmawati', 'petugas2@pengaduan.test', UserRole::Petugas, '081200000012'],
            ['Andi Pratama', 'pelapor1@pengaduan.test', UserRole::Pelapor, '081200000021'],
            ['Dewi Lestari', 'pelapor2@pengaduan.test', UserRole::Pelapor, '081200000022'],
            ['Rizky Ramadhan', 'pelapor3@pengaduan.test', UserRole::Pelapor, '081200000023'],
        ];

        foreach ($accounts as [$name, $email, $role, $phone]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['name' => $name, 'password' => 'password', 'phone' => $phone]);
            $user->role = $role;
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
