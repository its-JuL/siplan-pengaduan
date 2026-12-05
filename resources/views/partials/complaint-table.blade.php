{{-- Parameter: $complaints (paginator/collection), $showRoute (nama route detail), $showReporter (bool), $showAssignee (bool) --}}
@php
    $showReporter = $showReporter ?? true;
    $showAssignee = $showAssignee ?? true;
@endphp
<div class="table-responsive">
    <table class="table align-middle">
        <thead>
        <tr>
            <th>Tiket</th>
            <th>Pengaduan</th>
            @if ($showReporter)<th>Pelapor</th>@endif
            <th>Status</th>
            @if ($showAssignee)<th>Petugas</th>@endif
            <th>Tanggal</th>
            <th class="text-end">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($complaints as $c)
            <tr>
                <td><span class="ticket">{{ $c->ticket_number }}</span></td>
                <td>
                    <a href="{{ route($showRoute, $c) }}" class="cell-title text-truncate">{{ $c->title }}</a>
                    <span class="cell-sub"><i class="bi bi-tag me-1"></i>{{ $c->category->name }} · <i class="bi bi-geo-alt me-1"></i>{{ \Illuminate\Support\Str::limit($c->location, 40) }}</span>
                </td>
                @if ($showReporter)
                    <td class="text-nowrap">{{ $c->reporter->name }}</td>
                @endif
                <td><x-status-badge :status="$c->status" /></td>
                @if ($showAssignee)
                    <td class="text-nowrap">
                        @if ($c->assignee)
                            <span class="avatar avatar-sm me-1">{{ $c->assignee->initials() }}</span>{{ $c->assignee->name }}
                        @else
                            <span class="text-muted small">Belum ditugaskan</span>
                        @endif
                    </td>
                @endif
                <td class="text-nowrap">
                    {{ $c->submitted_at->translatedFormat('d M Y') }}
                    <div class="cell-sub">{{ $c->submitted_at->diffForHumans() }}</div>
                </td>
                <td class="text-end">
                    <a href="{{ route($showRoute, $c) }}" class="btn btn-light btn-sm">Detail <i class="bi bi-arrow-right-short"></i></a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">
                    <div class="empty"><i class="bi bi-inbox"></i>Tidak ada pengaduan yang ditemukan.</div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@if ($complaints instanceof \Illuminate\Contracts\Pagination\Paginator && $complaints->hasPages())
    <div class="card-body border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted">Menampilkan {{ $complaints->firstItem() }}–{{ $complaints->lastItem() }} dari {{ $complaints->total() }} pengaduan</span>
        {{ $complaints->onEachSide(1)->links() }}
    </div>
@endif
