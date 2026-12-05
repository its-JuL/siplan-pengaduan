<?php

namespace App\Enums;

/**
 * Alur status pengaduan:
 * Diajukan -> Diverifikasi -> Diproses -> Ditindaklanjuti -> Selesai
 * Ditolak dapat dipilih saat verifikasi (dari Diajukan atau Diverifikasi).
 */
enum ComplaintStatus: string
{
    case Diajukan = 'diajukan';
    case Diverifikasi = 'diverifikasi';
    case Diproses = 'diproses';
    case Ditindaklanjuti = 'ditindaklanjuti';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Diajukan',
            self::Diverifikasi => 'Diverifikasi',
            self::Diproses => 'Diproses',
            self::Ditindaklanjuti => 'Ditindaklanjuti',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Ditolak',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Diajukan => 'bi-send',
            self::Diverifikasi => 'bi-patch-check',
            self::Diproses => 'bi-gear',
            self::Ditindaklanjuti => 'bi-clipboard-check',
            self::Selesai => 'bi-check2-circle',
            self::Ditolak => 'bi-x-octagon',
        };
    }

    /** Kelas CSS badge (didefinisikan di public/css/app.css). */
    public function badgeClass(): string
    {
        return 'status-'.$this->value;
    }

    /** Status berikutnya yang diizinkan dari status ini. */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Diajukan => [self::Diverifikasi, self::Ditolak],
            self::Diverifikasi => [self::Diproses, self::Ditolak],
            self::Diproses => [self::Ditindaklanjuti],
            self::Ditindaklanjuti => [self::Selesai, self::Diproses],
            self::Selesai, self::Ditolak => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->nextStatuses(), true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Selesai, self::Ditolak], true);
    }

    /** Status yang dianggap "sedang diproses" untuk statistik dashboard. */
    public static function inProgress(): array
    {
        return [self::Diverifikasi, self::Diproses, self::Ditindaklanjuti];
    }

    /** Urutan langkah utama untuk tampilan progress. */
    public static function mainFlow(): array
    {
        return [self::Diajukan, self::Diverifikasi, self::Diproses, self::Ditindaklanjuti, self::Selesai];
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
