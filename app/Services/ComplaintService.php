<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Logika bisnis pengaduan dipusatkan di sini agar controller tetap tipis
 * dan setiap perubahan status SELALU tercatat di riwayat (complaint_updates).
 */
class ComplaintService
{
    public const TICKET_PREFIX = 'ADU';

    /**
     * Membuat pengaduan baru oleh pelapor + catatan riwayat pertama.
     *
     * @param  array{category_id:int,title:string,description:string,location:string,incident_date?:string|null}  $data
     */
    public function create(User $reporter, array $data): Complaint
    {
        $attempts = 0;

        while (true) {
            try {
                return DB::transaction(function () use ($reporter, $data) {
                    $complaint = new Complaint($data);
                    $complaint->user_id = $reporter->id;
                    $complaint->status = ComplaintStatus::Diajukan;
                    $complaint->submitted_at = now();
                    $complaint->ticket_number = $this->generateTicketNumber();
                    $complaint->save();

                    $complaint->updates()->create([
                        'user_id' => $reporter->id,
                        'previous_status' => null,
                        'new_status' => ComplaintStatus::Diajukan,
                        'note' => 'Pengaduan diajukan oleh pelapor.',
                    ]);

                    return $complaint;
                });
            } catch (UniqueConstraintViolationException $e) {
                // Dua pengaduan dibuat bersamaan dan mendapat nomor yang sama: coba lagi.
                if (++$attempts >= 5) {
                    throw $e;
                }
            }
        }
    }

    /**
     * Nomor tiket unik: ADU-YYYYMMDD-NNNN (urut per hari).
     * Keunikan dijamin juga oleh UNIQUE index pada kolom ticket_number.
     */
    public function generateTicketNumber(?Carbon $date = null): string
    {
        $date ??= now();
        $prefix = self::TICKET_PREFIX.'-'.$date->format('Ymd').'-';

        $last = Complaint::where('ticket_number', 'like', $prefix.'%')
            ->orderByDesc('ticket_number')
            ->value('ticket_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Petugas memperbarui status dan/atau menambahkan catatan tindak lanjut.
     * Jika $newStatus null, hanya catatan yang ditambahkan (status tetap).
     */
    public function addUpdate(Complaint $complaint, User $actor, ?ComplaintStatus $newStatus, ?string $note): Complaint
    {
        $current = $complaint->status;
        $target = $newStatus ?? $current;

        if ($target !== $current && ! $current->canTransitionTo($target)) {
            throw ValidationException::withMessages([
                'status' => "Status tidak dapat diubah dari {$current->label()} menjadi {$target->label()}.",
            ]);
        }

        if ($target === $current && blank($note)) {
            throw ValidationException::withMessages([
                'note' => 'Isi catatan tindak lanjut jika status tidak diubah.',
            ]);
        }

        return DB::transaction(function () use ($complaint, $actor, $current, $target, $note) {
            $complaint->status = $target;

            // Petugas yang pertama kali menangani otomatis menjadi penanggung jawab.
            if ($complaint->assigned_to === null && $actor->isPetugas()) {
                $complaint->assigned_to = $actor->id;
            }
            $complaint->save();

            $complaint->updates()->create([
                'user_id' => $actor->id,
                'previous_status' => $current,
                'new_status' => $target,
                'note' => $note,
            ]);

            return $complaint;
        });
    }

    /** Administrator menugaskan / melepas petugas penanggung jawab. */
    public function assign(Complaint $complaint, User $actor, ?User $officer): Complaint
    {
        return DB::transaction(function () use ($complaint, $actor, $officer) {
            $complaint->assigned_to = $officer?->id;
            $complaint->save();

            $complaint->updates()->create([
                'user_id' => $actor->id,
                'previous_status' => $complaint->status,
                'new_status' => $complaint->status,
                'note' => $officer
                    ? "Pengaduan ditugaskan kepada petugas {$officer->name}."
                    : 'Penugasan petugas dilepas.',
            ]);

            return $complaint;
        });
    }
}
