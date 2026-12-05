@php
    $user = auth()->user();
    $role = $user->role;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SIPLAN</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark"><i class="bi bi-megaphone-fill"></i></span>
            <span>
                <span class="brand-name d-block">SIPLAN</span>
                <span class="brand-sub">Sistem Pengaduan &amp; Layanan</span>
            </span>
        </a>

        <nav class="flex-grow-1 overflow-auto pb-3">
            @include('partials.nav.'.$role->value)
        </nav>

        <div class="sidebar-foot">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock"></i>
                <span>Masuk sebagai <strong class="text-white">{{ $role->label() }}</strong></span>
            </div>
        </div>
    </aside>
    <div class="sidebar-backdrop"></div>

    {{-- ===================== MAIN ===================== --}}
    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none px-2" type="button" data-sidebar-toggle aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="page-crumb d-none d-sm-block">
                {{ $role->label() }} <i class="bi bi-chevron-right mx-1 small"></i> <strong>@yield('title', 'Dashboard')</strong>
            </div>

            <div class="ms-auto d-flex align-items-center gap-2">
                @if ($user->isPelapor())
                    <a href="{{ route('pelapor.complaints.create') }}" class="btn btn-primary btn-sm d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i> Buat Pengaduan
                    </a>
                @endif
                <div class="dropdown">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar">{{ $user->initials() }}</span>
                        <span class="text-start d-none d-sm-block">
                            <span class="name d-block">{{ $user->name }}</span>
                            <span class="role">{{ $role->label() }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="small text-muted">{{ $user->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="footer">
            &copy; {{ date('Y') }} SIPLAN · Sistem Pengaduan dan Layanan — Proyek UAS Keamanan Komputer
        </footer>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
