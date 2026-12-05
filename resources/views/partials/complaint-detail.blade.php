{{-- Informasi utama pengaduan (dipakai oleh admin, petugas, dan pelapor). Parameter: $complaint, $showReporter --}}
@use('App\Enums\ComplaintStatus')
@php
    $showReporter = $showReporter ?? true;
    $step = $complaint->progressStep();
    $rejected = $complaint->status === ComplaintStatus::Ditolak;
@endphp

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
            <span class="ticket fs-6">{{ $complaint->ticket_number }}</span>
            <x-status-badge :status="$complaint->status" />
        </div>
        <h1 class="h4 mb-1">{{ $complaint->title }}</h1>
        <div class="text-muted small mb-4">
            Diajukan {{ $complaint->submitted_at->translatedFormat('l, d F Y · H:i') }} WIB
        </div>

        @if ($rejected)
            <div class="alert alert-danger d-flex gap-2 mb-0">
                <i class="bi bi-x-octagon-fill mt-1"></i>
                <div>Pengaduan ini <strong>ditolak</strong>. Lihat alasan pada riwayat tindak lanjut.</div>
            </div>
        @else
            <div class="steps" aria-label="Progres pengaduan">
                @foreach (ComplaintStatus::mainFlow() as $i => $s)
                    <div class="step {{ $i < $step || $complaint->status === ComplaintStatus::Selesai ? 'done' : ($i === $step ? 'current' : '') }}">
                        <div class="bullet"><i class="bi {{ $i < $step || $complaint->status === ComplaintStatus::Selesai ? 'bi-check-lg' : $s->icon() }}"></i></div>
                        <span class="lbl">{{ $s->label() }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h2>Detail Pengaduan</h2></div>
    <div class="card-body">
        <dl class="meta-list mb-4">
            <dt>Kategori</dt>
            <dd><i class="bi bi-tag me-1 text-muted"></i>{{ $complaint->category->name }}</dd>
            <dt>Lokasi kejadian</dt>
            <dd><i class="bi bi-geo-alt me-1 text-muted"></i>{{ $complaint->location }}</dd>
            <dt>Tanggal kejadian</dt>
            <dd>{{ $complaint->incident_date?->translatedFormat('d F Y') ?? '—' }}</dd>
            <dt>Tanggal pengaduan</dt>
            <dd>{{ $complaint->submitted_at->translatedFormat('d F Y, H:i') }}</dd>
            @if ($showReporter)
                <dt>Pelapor</dt>
                <dd>{{ $complaint->reporter->name }} <span class="text-muted fw-normal">· {{ $complaint->reporter->email }}</span></dd>
            @endif
            <dt>Petugas</dt>
            <dd>{{ $complaint->assignee?->name ?? 'Belum ditugaskan' }}</dd>
        </dl>
        <div class="small-caps mb-2">Deskripsi</div>
        <div class="desc-box">{{ $complaint->description }}</div>
    </div>
</div>
