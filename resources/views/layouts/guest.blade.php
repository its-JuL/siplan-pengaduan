<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · SIPLAN</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrap">
    <aside class="auth-aside">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-mark"><i class="bi bi-megaphone-fill"></i></span>
            <span>
                <span class="brand-name d-block text-white">SIPLAN</span>
                <span class="brand-sub">Sistem Pengaduan &amp; Layanan</span>
            </span>
        </div>

        <div>
            <h1>Sampaikan keluhan Anda, pantau penanganannya hingga tuntas.</h1>
            <p class="mt-3 mb-0" style="max-width: 30rem">Setiap pengaduan mendapat nomor tiket unik dan setiap tindak lanjut dari petugas tercatat secara transparan.</p>
            <div class="flow">
                @foreach (\App\Enums\ComplaintStatus::mainFlow() as $i => $s)
                    @if ($i > 0)<i class="bi bi-chevron-right"></i>@endif
                    <span><i class="bi {{ $s->icon() }} me-1"></i>{{ $s->label() }}</span>
                @endforeach
            </div>
        </div>

        <div class="small" style="color:#7fa0ad">Proyek UAS Keamanan Komputer · Simulasi layanan pengaduan</div>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                <span class="brand-mark"><i class="bi bi-megaphone-fill"></i></span>
                <span class="brand-name">SIPLAN</span>
            </div>
            @yield('content')
        </div>
    </main>
</div>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
