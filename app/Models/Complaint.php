<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    /**
     * Kolom yang boleh diisi dari formulir pelapor.
     * ticket_number, user_id, status, assigned_to & submitted_at diisi oleh sistem (ComplaintService).
     */
    protected $fillable = ['category_id', 'title', 'description', 'location', 'incident_date'];

    protected function casts(): array
    {
        return [
            'status' => ComplaintStatus::class,
            'submitted_at' => 'datetime',
            'incident_date' => 'date',
        ];
    }

    // ---------------------------------------------------------------- Relations

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComplaintCategory::class, 'category_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ComplaintUpdate::class)->orderBy('created_at')->orderBy('id');
    }

    // ---------------------------------------------------------------- Scopes

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    /**
     * Pencarian & filter dari query string: q, status, category, assigned.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['q'] ?? null, function (Builder $q, string $term) {
            $q->where(function (Builder $w) use ($term) {
                $like = '%'.$term.'%';
                $w->where('ticket_number', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhereHas('reporter', fn (Builder $r) => $r->where('name', 'like', $like));
            });
        });

        $query->when($filters['status'] ?? null, function (Builder $q, string $status) {
            if (ComplaintStatus::tryFrom($status)) {
                $q->where('status', $status);
            }
        });

        $query->when($filters['category'] ?? null, fn (Builder $q, $cat) => $q->where('category_id', (int) $cat));

        $query->when($filters['assigned'] ?? null, function (Builder $q, $assigned) {
            if ($assigned === 'none') {
                $q->whereNull('assigned_to');
            } elseif (ctype_digit((string) $assigned)) {
                $q->where('assigned_to', (int) $assigned);
            }
        });

        return $query;
    }

    // ---------------------------------------------------------------- Helpers

    /** Indeks langkah pada alur utama (untuk progress bar). Ditolak = -1. */
    public function progressStep(): int
    {
        $idx = array_search($this->status, ComplaintStatus::mainFlow(), true);

        return $idx === false ? -1 : $idx;
    }
}
