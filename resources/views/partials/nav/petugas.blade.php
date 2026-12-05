<div class="nav-section">Utama</div>
<a href="{{ route('petugas.dashboard') }}" class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i> Dashboard
</a>

<div class="nav-section">Pengelolaan Laporan</div>
<a href="{{ route('petugas.complaints.index') }}" class="nav-link {{ request()->routeIs('petugas.complaints.*') && ! request()->hasAny(['status', 'assigned']) ? 'active' : '' }}">
    <i class="bi bi-inboxes"></i> Semua Laporan
</a>
<a href="{{ route('petugas.complaints.index', ['status' => 'diajukan']) }}" class="nav-link {{ request('status') === 'diajukan' ? 'active' : '' }}">
    <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
    @if ($pendingCount > 0)<span class="count">{{ $pendingCount }}</span>@endif
</a>
<a href="{{ route('petugas.complaints.index', ['assigned' => 'me']) }}" class="nav-link {{ request('assigned') === 'me' ? 'active' : '' }}">
    <i class="bi bi-person-check"></i> Tugas Saya
</a>
