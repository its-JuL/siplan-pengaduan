@extends('layouts.app')
@section('title', 'Detail Pengaduan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pelapor.complaints.index') }}" class="small"><i class="bi bi-arrow-left me-1"></i>Kembali ke pengaduan saya</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            @include('partials.complaint-detail', ['complaint' => $complaint, 'showReporter' => false])
        </div>
        <div class="col-xl-5">
            @include('partials.timeline', ['complaint' => $complaint])
        </div>
    </div>
@endsection
