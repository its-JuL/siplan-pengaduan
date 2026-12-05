<div class="nav-section">Utama</div>
<a href="{{ route('pelapor.dashboard') }}" class="nav-link {{ request()->routeIs('pelapor.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i> Dashboard
</a>

<div class="nav-section">Pengaduan</div>
<a href="{{ route('pelapor.complaints.create') }}" class="nav-link {{ request()->routeIs('pelapor.complaints.create') ? 'active' : '' }}">
    <i class="bi bi-plus-circle"></i> Buat Pengaduan
</a>
<a href="{{ route('pelapor.complaints.index') }}" class="nav-link {{ request()->routeIs('pelapor.complaints.index', 'pelapor.complaints.show') ? 'active' : '' }}">
    <i class="bi bi-journal-text"></i> Pengaduan Saya
</a>
