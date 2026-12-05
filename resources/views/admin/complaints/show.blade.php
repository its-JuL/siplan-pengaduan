@extends('layouts.app')
@section('title', 'Detail Pengaduan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.complaints.index') }}" class="small"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar pengaduan</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            @include('partials.complaint-detail', ['complaint' => $complaint])
        </div>
        <div class="col-xl-5">
            <div class="card mb-4">
                <div class="card-header"><h2><i class="bi bi-person-check me-2 text-muted"></i>Penugasan Petugas</h2></div>
                <div class="card-body">
                    @can('assign', $complaint)
                        <form method="POST" action="{{ route('admin.complaints.assign', $complaint) }}">
                            @csrf
                            @method('PATCH')
                            <label for="assigned_to" class="form-label">Petugas penanggung jawab</label>
                            <div class="d-flex gap-2">
                                <select id="assigned_to" name="assigned_to" class="form-select">
                                    <option value="">— Belum ditugaskan —</option>
                                    @foreach ($officers as $o)
                                        <option value="{{ $o->id }}" @selected($complaint->assigned_to === $o->id)>{{ $o->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary text-nowrap">Simpan</button>
                            </div>
                            <div class="form-text">Perubahan penugasan akan tercatat pada riwayat tindak lanjut.</div>
                        </form>
                    @else
                        <p class="mb-0 text-muted small">
                            Penanggung jawab: <strong class="text-body">{{ $complaint->assignee?->name ?? '—' }}</strong>.
                            Penugasan tidak dapat diubah karena pengaduan sudah berstatus final.
                        </p>
                    @endcan
                </div>
            </div>

            @include('partials.timeline', ['complaint' => $complaint])
        </div>
    </div>
@endsection
