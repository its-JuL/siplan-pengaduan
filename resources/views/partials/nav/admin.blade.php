<div class="nav-section">Utama</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i> Dashboard
</a>
<a href="{{ route('admin.complaints.index') }}" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
    <i class="bi bi-inboxes"></i> Semua Pengaduan
    @if ($pendingCount > 0)<span class="count">{{ $pendingCount }}</span>@endif
</a>

<div class="nav-section">Master Data</div>
<a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
    <i class="bi bi-tags"></i> Kategori Pengaduan
</a>

<div class="nav-section">Akun</div>
<a href="{{ route('admin.users.index', ['role' => 'petugas']) }}" class="nav-link {{ request()->routeIs('admin.users.*') && request('role') === 'petugas' ? 'active' : '' }}">
    <i class="bi bi-person-badge"></i> Akun Petugas
</a>
<a href="{{ route('admin.users.index', ['role' => 'pelapor']) }}" class="nav-link {{ request()->routeIs('admin.users.*') && request('role') === 'pelapor' ? 'active' : '' }}">
    <i class="bi bi-people"></i> Akun Pelapor
</a>
<a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') && ! in_array(request('role'), ['petugas', 'pelapor']) ? 'active' : '' }}">
    <i class="bi bi-person-gear"></i> Semua Akun
</a>
