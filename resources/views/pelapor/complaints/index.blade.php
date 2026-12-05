@extends('layouts.app')
@section('title', 'Pengaduan Saya')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengaduan Saya</h1>
            <p>Daftar seluruh pengaduan yang telah Anda kirimkan.</p>
        </div>
        <a href="{{ route('pelapor.complaints.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Pengaduan</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            @include('partials.complaint-filters', ['action' => route('pelapor.complaints.index')])
        </div>
    </div>

    <div class="card">
        @include('partials.complaint-table', ['complaints' => $complaints, 'showRoute' => 'pelapor.complaints.show', 'showReporter' => false, 'showAssignee' => false])
    </div>
@endsection
