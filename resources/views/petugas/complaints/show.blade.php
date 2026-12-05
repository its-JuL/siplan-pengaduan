@extends('layouts.app')
@section('title', 'Detail Laporan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('petugas.complaints.index') }}" class="small"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar laporan</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            @include('partials.complaint-detail', ['complaint' => $complaint])

            <div class="card mb-4" id="tindak-lanjut">
                <div class="card-header"><h2><i class="bi bi-pencil-square me-2 text-muted"></i>Perbarui Status &amp; Tindak Lanjut</h2></div>
                <div class="card-body">
                    @can('process', $complaint)
                        <form method="POST" action="{{ route('petugas.complaints.updates.store', $complaint) }}" id="status-form" novalidate>
                            @csrf
                            <div class="form-label">Ubah status menjadi</div>
                            <div class="row g-2 mb-3">
                                <div class="col-sm-6 col-lg-4">
                                    <input type="radio" class="btn-check" name="status" id="st-none" value="" @checked(old('status', '') === '')>
                                    <label class="status-option" for="st-none">
                                        <i class="bi bi-chat-left-text text-muted"></i>
                                        <span><span class="fw-semibold d-block small">Tetap</span><span class="cell-sub">Hanya tambah catatan</span></span>
                                    </label>
                                </div>
                                @foreach ($complaint->status->nextStatuses() as $next)
                                    <div class="col-sm-6 col-lg-4">
                                        <input type="radio" class="btn-check" name="status" id="st-{{ $next->value }}" value="{{ $next->value }}" @checked(old('status') === $next->value)>
                                        <label class="status-option" for="st-{{ $next->value }}">
                                            <i class="bi {{ $next->icon() }}"></i>
                                            <span><span class="fw-semibold d-block small">{{ $next->label() }}</span><span class="cell-sub">dari {{ $complaint->status->label() }}</span></span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('status')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                            <label for="note" class="form-label">Catatan tindak lanjut</label>
                            <textarea id="note" name="note" rows="4" maxlength="2000" class="form-control @error('note') is-invalid @enderror" placeholder="Contoh: Tim lapangan telah meninjau lokasi dan menjadwalkan perbaikan." data-counter="#note-count">{{ old('note') }}</textarea>
                            <div class="d-flex justify-content-between">
                                <div class="form-text" id="note-hint"></div>
                                <div class="form-text" id="note-count"></div>
                            </div>
                            @error('note')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                                <button type="submit" class="btn btn-primary" data-loading="Menyimpan…"><i class="bi bi-send me-1"></i>Simpan Pembaruan</button>
                                @if (! $complaint->assigned_to)
                                    <span class="small text-muted"><i class="bi bi-info-circle me-1"></i>Anda akan otomatis menjadi petugas penanggung jawab.</span>
                                @endif
                            </div>
                        </form>
                    @else
                        <div class="d-flex gap-2 text-muted">
                            <i class="bi bi-lock mt-1"></i>
                            <div class="small">
                                @if ($complaint->status->isFinal())
                                    Laporan ini sudah berstatus <strong>{{ $complaint->status->label() }}</strong> sehingga tidak dapat diperbarui lagi.
                                @else
                                    Laporan ini ditangani oleh <strong>{{ $complaint->assignee?->name }}</strong>. Hanya petugas penanggung jawab yang dapat memperbarui status.
                                @endif
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            @include('partials.timeline', ['complaint' => $complaint])
        </div>
    </div>
@endsection
