@extends('layouts.app')
@php $editing = $category->exists; @endphp
@section('title', $editing ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.categories.index') }}" class="small"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar kategori</a>
    </div>

    <div class="row">
        <div class="col-lg-7 col-xl-6">
            <div class="card">
                <div class="card-header"><h2>{{ $editing ? 'Ubah Kategori' : 'Tambah Kategori Baru' }}</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" novalidate>
                        @csrf
                        @if ($editing) @method('PUT') @endif

                        <div class="mb-3">
                            <label for="name" class="form-label required">Nama kategori</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="100" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea id="description" name="description" rows="4" maxlength="500" class="form-control @error('description') is-invalid @enderror" data-counter="#desc-count">{{ old('description', $category->description) }}</textarea>
                            <div class="d-flex justify-content-between">
                                <div class="form-text">Penjelasan singkat jenis pengaduan yang masuk kategori ini.</div>
                                <div class="form-text" id="desc-count"></div>
                            </div>
                            @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $editing ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
