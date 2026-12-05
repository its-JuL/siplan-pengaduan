<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintUpdate extends Model
{
    protected $fillable = ['complaint_id', 'user_id', 'previous_status', 'new_status', 'note'];

    protected function casts(): array
    {
        return [
            'previous_status' => ComplaintStatus::class,
            'new_status' => ComplaintStatus::class,
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** True jika pembaruan ini mengubah status (bukan sekadar catatan). */
    public function changedStatus(): bool
    {
        return $this->previous_status !== $this->new_status;
    }
}
