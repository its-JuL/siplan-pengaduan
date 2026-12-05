<?php

namespace App\Enums;

/**
 * Daftar peran pengguna (RBAC).
 * Satu-satunya sumber kebenaran untuk nama role di seluruh aplikasi.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Pelapor = 'pelapor';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Petugas => 'Petugas',
            self::Pelapor => 'Pelapor',
        };
    }

    /** Nama route dashboard untuk role ini. */
    public function dashboardRoute(): string
    {
        return $this->value.'.dashboard';
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'role-admin',
            self::Petugas => 'role-petugas',
            self::Pelapor => 'role-pelapor',
        };
    }

    /** @return array<string, string> value => label */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}
