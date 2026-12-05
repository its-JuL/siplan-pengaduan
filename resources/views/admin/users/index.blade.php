@extends('layouts.app')
@php
    $title = match ($role?->value) {
        'petugas' => 'Akun Petugas',
        'pelapor' => 'Akun Pelapor',
        'admin' => 'Akun Administrator',
        default => 'Semua Akun',
    };
@endphp
@section('title', $title)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $title }}</h1>
            <p>Kelola akun yang dapat mengakses aplikasi.</p>
        </div>
        <a href="{{ route('admin.users.create', ['role' => $role?->value]) }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Tambah {{ $role ? $role->label() : 'Akun' }}
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex flex-wrap gap-2 align-items-center">
            <div class="btn-group flex-wrap" role="group" aria-label="Filter role">
                <a href="{{ route('admin.users.index', ['q' => request('q')]) }}" class="btn btn-sm {{ ! $role ? 'btn-primary' : 'btn-light' }}">Semua <span class="opacity-75">({{ $counts->sum() }})</span></a>
                @foreach (\App\Enums\UserRole::cases() as $r)
                    <a href="{{ route('admin.users.index', ['role' => $r->value, 'q' => request('q')]) }}" class="btn btn-sm {{ $role === $r ? 'btn-primary' : 'btn-light' }}">
                        {{ $r->label() }} <span class="opacity-75">({{ $counts[$r->value] ?? 0 }})</span>
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.users.index') }}" class="ms-auto d-flex gap-2" style="min-width: 260px">
                @if ($role)<input type="hidden" name="role" value="{{ $role->value }}">@endif
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email…">
                </div>
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>No. Telepon</th>
                    <th class="text-center">Aktivitas</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar">{{ $u->initials() }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $u->name }} @if ($u->is(auth()->user()))<span class="badge text-bg-light border ms-1">Anda</span>@endif</div>
                                    <div class="cell-sub">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="role-badge {{ $u->role->badgeClass() }}">{{ $u->role->label() }}</span></td>
                        <td class="text-nowrap">{{ $u->phone ?: '—' }}</td>
                        <td class="text-center small text-nowrap">
                            @if ($u->isPelapor())
                                {{ $u->complaints_count }} pengaduan
                            @elseif ($u->isPetugas())
                                {{ $u->assigned_complaints_count }} ditangani
                            @else
                                —
                            @endif
                        </td>
                        <td class="text-nowrap small">{{ $u->created_at?->translatedFormat('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i> Ubah</a>
                            @unless ($u->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" data-confirm="Hapus akun &quot;{{ $u->name }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm text-danger"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty"><i class="bi bi-people"></i>Tidak ada akun yang ditemukan.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-body border-top d-flex justify-content-end">{{ $users->onEachSide(1)->links() }}</div>
        @endif
    </div>
@endsection
