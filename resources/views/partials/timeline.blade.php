{{-- Riwayat tindak lanjut. Parameter: $complaint (dengan relasi updates.user) --}}
<div class="card">
    <div class="card-header">
        <h2><i class="bi bi-clock-history me-2 text-muted"></i>Riwayat Tindak Lanjut</h2>
        <span class="small text-muted">{{ $complaint->updates->count() }} catatan</span>
    </div>
    <div class="card-body">
        <ul class="timeline">
            @foreach ($complaint->updates->sortByDesc(fn ($u) => [$u->created_at, $u->id]) as $u)
                <li>
                    @if ($u->changedStatus())
                        <span class="t-icon dot-{{ $u->new_status->value }}"><i class="bi {{ $u->new_status->icon() }}"></i></span>
                    @else
                        <span class="t-icon note"><i class="bi bi-chat-left-text"></i></span>
                    @endif
                    <div class="t-head">
                        @if ($u->previous_status === null)
                            <strong>Pengaduan dibuat</strong>
                            <x-status-badge :status="$u->new_status" />
                        @elseif ($u->changedStatus())
                            <strong>Status diubah</strong>
                            <x-status-badge :status="$u->previous_status" />
                            <i class="bi bi-arrow-right text-muted"></i>
                            <x-status-badge :status="$u->new_status" />
                        @else
                            <strong>Catatan tindak lanjut</strong>
                        @endif
                    </div>
                    @if ($u->note)
                        <div class="t-note">{{ $u->note }}</div>
                    @endif
                    <div class="t-by">
                        <i class="bi bi-person me-1"></i>{{ $u->user->name }}
                        <span class="role-badge {{ $u->user->role->badgeClass() }} ms-1">{{ $u->user->role->label() }}</span>
                        <span class="mx-1">·</span>
                        <span title="{{ $u->created_at->translatedFormat('d F Y H:i') }}">{{ $u->created_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
