{{-- Parameter: $action (url), $filters, $categories, $officers (opsional, admin), $assignedMine (opsional, petugas) --}}
@php
    $officers = $officers ?? null;
    $assignedMine = $assignedMine ?? false;
    $hasAssigned = $officers || $assignedMine;
@endphp
<form method="GET" action="{{ $action }}" class="filter-bar {{ $hasAssigned ? 'has-4' : '' }}">
    <div class="search input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Cari nomor tiket, judul, lokasi{{ $hasAssigned ? ', pelapor' : '' }}…">
    </div>
    <select name="status" class="form-select" data-autosubmit aria-label="Filter status">
        <option value="">Semua status</option>
        @foreach (\App\Enums\ComplaintStatus::cases() as $s)
            <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') === $s->value)>{{ $s->label() }}</option>
        @endforeach
    </select>
    <select name="category" class="form-select" data-autosubmit aria-label="Filter kategori">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected((string) ($filters['category'] ?? '') === (string) $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    @if ($officers)
        <select name="assigned" class="form-select" data-autosubmit aria-label="Filter petugas">
            <option value="">Semua petugas</option>
            <option value="none" @selected(($filters['assigned'] ?? '') === 'none')>Belum ditugaskan</option>
            @foreach ($officers as $o)
                <option value="{{ $o->id }}" @selected((string) ($filters['assigned'] ?? '') === (string) $o->id)>{{ $o->name }}</option>
            @endforeach
        </select>
    @elseif ($assignedMine)
        <select name="assigned" class="form-select" data-autosubmit aria-label="Filter penugasan">
            <option value="">Semua penugasan</option>
            <option value="me" @selected(($filters['assigned'] ?? '') === 'me')>Tugas saya</option>
            <option value="none" @selected(($filters['assigned'] ?? '') === 'none')>Belum ditugaskan</option>
        </select>
    @endif
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Terapkan</button>
        @if (array_filter($filters))
            <a href="{{ $action }}" class="btn btn-light" title="Reset filter"><i class="bi bi-x-lg"></i></a>
        @endif
    </div>
</form>
