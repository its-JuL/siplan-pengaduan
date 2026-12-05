@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
    <h2 class="h3 mb-1">Masuk ke akun Anda</h2>
    <p class="text-muted mb-4">Gunakan email dan password yang terdaftar.</p>

    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="username">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2" data-loading="Memproses…">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-4">
        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sebagai pelapor</a>
    </p>

    @if (app()->environment('local'))
        <div class="demo-box">
            <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun demo (password: <code>password</code>)</div>
            <div class="d-grid">
                <button type="button" data-demo-email="admin@pengaduan.test">Administrator — admin@pengaduan.test</button>
                <button type="button" data-demo-email="petugas1@pengaduan.test">Petugas — petugas1@pengaduan.test</button>
                <button type="button" data-demo-email="pelapor1@pengaduan.test">Pelapor — pelapor1@pengaduan.test</button>
            </div>
            <div class="text-muted mt-1" style="font-size:.72rem">Kotak ini hanya tampil saat APP_ENV=local.</div>
        </div>
    @endif
@endsection
