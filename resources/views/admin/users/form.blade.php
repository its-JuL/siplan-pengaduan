@extends('layouts.app')
@php $editing = $user->exists; @endphp
@section('title', $editing ? 'Ubah Akun' : 'Tambah Akun')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.users.index', ['role' => $user->role?->value]) }}" class="small"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar akun</a>
    </div>

    <div class="row">
        <div class="col-lg-8 col-xl-7">
            <div class="card">
                <div class="card-header"><h2>{{ $editing ? 'Ubah Akun: '.$user->name : 'Tambah Akun Baru' }}</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" novalidate>
                        @csrf
                        @if ($editing) @method('PUT') @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label required">Nama lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="100" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label required">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="150" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">No. telepon</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" maxlength="20">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label required">Role</label>
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required @disabled($editing && $user->is(auth()->user()))>
                                    @foreach (\App\Enums\UserRole::options() as $value => $label)
                                        <option value="{{ $value }}" @selected(old('role', $user->role?->value) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @if ($editing && $user->is(auth()->user()))
                                    <input type="hidden" name="role" value="{{ $user->role->value }}">
                                    <div class="form-text">Role akun sendiri tidak dapat diubah.</div>
                                @endif
                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12"><hr class="my-1"><div class="small-caps mt-2">{{ $editing ? 'Ganti password (opsional)' : 'Password' }}</div></div>
                            <div class="col-md-6">
                                <label for="password" class="form-label {{ $editing ? '' : 'required' }}">Password</label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" @required(! $editing)>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label {{ $editing ? '' : 'required' }}">Ulangi password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" @required(! $editing)>
                            </div>
                            <div class="col-12 form-text mt-1">Minimal 8 karakter.{{ $editing ? ' Kosongkan jika tidak ingin mengganti password.' : '' }}</div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $editing ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
                            <a href="{{ route('admin.users.index', ['role' => $user->role?->value]) }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
