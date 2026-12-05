@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
    <h2 class="h3 mb-1">Daftar akun pelapor</h2>
    <p class="text-muted mb-4">Buat akun untuk mengirim dan memantau pengaduan.</p>

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label required">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="100" autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label required">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required maxlength="150" autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">No. telepon</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" maxlength="20" placeholder="08xxxxxxxxxx">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label for="password" class="form-label required">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label for="password_confirmation" class="form-label required">Ulangi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
            </div>
            <div class="col-12 form-text mt-1">Minimal 8 karakter.</div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2" data-loading="Mendaftarkan…">
            <i class="bi bi-person-plus me-1"></i> Daftar
        </button>
    </form>

    <p class="text-center text-muted mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
@endsection
