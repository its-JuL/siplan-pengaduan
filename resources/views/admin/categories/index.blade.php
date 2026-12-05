@extends('layouts.app')
@section('title', 'Kategori Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kategori Pengaduan</h1>
            <p>Kategori yang dapat dipilih pelapor saat membuat pengaduan.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th style="width:56px">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Pengaduan</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $i => $cat)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-semibold text-nowrap"><i class="bi bi-tag text-muted me-2"></i>{{ $cat->name }}</td>
                        <td class="text-muted small" style="min-width: 240px">{{ $cat->description ?: '—' }}</td>
                        <td class="text-center"><span class="status-badge status-diajukan">{{ $cat->complaints_count }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i> Ubah</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline" data-confirm="Hapus kategori &quot;{{ $cat->name }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger" @disabled($cat->complaints_count > 0)
                                        title="{{ $cat->complaints_count > 0 ? 'Kategori masih digunakan pengaduan' : 'Hapus kategori' }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty"><i class="bi bi-tags"></i>Belum ada kategori.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body border-top small text-muted">
            <i class="bi bi-info-circle me-1"></i>Kategori yang sudah digunakan oleh pengaduan tidak dapat dihapus untuk menjaga integritas data.
        </div>
    </div>
@endsection
