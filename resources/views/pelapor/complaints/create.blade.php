@extends('layouts.app')
@section('title', 'Buat Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Buat Pengaduan Baru</h1>
            <p>Isi formulir dengan jelas agar petugas dapat menindaklanjuti dengan cepat.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('pelapor.complaints.store') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nomor tiket</label>
                                <input type="text" class="form-control bg-light" value="Dibuat otomatis setelah dikirim" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal pengaduan</label>
                                <input type="text" class="form-control bg-light" value="{{ now()->translatedFormat('d F Y') }}" disabled>
                            </div>

                            <div class="col-12">
                                <label for="title" class="form-label required">Judul pengaduan</label>
                                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" maxlength="150" placeholder="Contoh: Jalan berlubang di depan sekolah" required autofocus>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category_id" class="form-label required">Kategori</label>
                                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">— Pilih kategori —</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="incident_date" class="form-label">Tanggal kejadian</label>
                                <input type="date" id="incident_date" name="incident_date" value="{{ old('incident_date') }}" max="{{ now()->toDateString() }}" class="form-control @error('incident_date') is-invalid @enderror">
                                @error('incident_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="location" class="form-label required">Lokasi kejadian</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" id="location" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" maxlength="255" placeholder="Nama jalan, nomor, kelurahan, atau patokan" required>
                                    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label required">Deskripsi pengaduan</label>
                                <textarea id="description" name="description" rows="6" maxlength="5000" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan apa yang terjadi, sejak kapan, dan dampaknya." required data-counter="#desc-count">{{ old('description') }}</textarea>
                                <div class="d-flex justify-content-between">
                                    <div class="form-text">Minimal 20 karakter.</div>
                                    <div class="form-text" id="desc-count"></div>
                                </div>
                                @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary" data-loading="Mengirim…"><i class="bi bi-send me-1"></i>Kirim Pengaduan</button>
                            <a href="{{ route('pelapor.complaints.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h2><i class="bi bi-lightbulb me-2 text-muted"></i>Tips Pengaduan</h2></div>
                <div class="card-body small">
                    <ul class="ps-3 mb-4">
                        <li class="mb-2">Gunakan judul singkat yang menggambarkan masalah.</li>
                        <li class="mb-2">Sebutkan lokasi sedetail mungkin beserta patokan.</li>
                        <li class="mb-2">Jelaskan kronologi dan dampak yang dirasakan.</li>
                        <li>Simpan nomor tiket untuk memantau perkembangan.</li>
                    </ul>
                    <div class="small-caps mb-2">Alur penanganan</div>
                    @foreach (\App\Enums\ComplaintStatus::mainFlow() as $i => $s)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="status-badge {{ $s->badgeClass() }}">{{ $i + 1 }}. {{ $s->label() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
