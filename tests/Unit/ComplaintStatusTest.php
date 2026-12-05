<?php

namespace Tests\Unit;

use App\Enums\ComplaintStatus as S;
use PHPUnit\Framework\TestCase;

class ComplaintStatusTest extends TestCase
{
    public function test_alur_status_utama_valid(): void
    {
        $this->assertTrue(S::Diajukan->canTransitionTo(S::Diverifikasi));
        $this->assertTrue(S::Diverifikasi->canTransitionTo(S::Diproses));
        $this->assertTrue(S::Diproses->canTransitionTo(S::Ditindaklanjuti));
        $this->assertTrue(S::Ditindaklanjuti->canTransitionTo(S::Selesai));
    }

    public function test_ditolak_hanya_dari_tahap_verifikasi(): void
    {
        $this->assertTrue(S::Diajukan->canTransitionTo(S::Ditolak));
        $this->assertTrue(S::Diverifikasi->canTransitionTo(S::Ditolak));
        $this->assertFalse(S::Diproses->canTransitionTo(S::Ditolak));
    }

    public function test_tidak_boleh_melompati_tahap_dan_status_final_terkunci(): void
    {
        $this->assertFalse(S::Diajukan->canTransitionTo(S::Selesai));
        $this->assertSame([], S::Selesai->nextStatuses());
        $this->assertSame([], S::Ditolak->nextStatuses());
        $this->assertTrue(S::Selesai->isFinal());
    }
}
