@extends('layouts.app')
@section('title', 'Semua Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Semua Pengaduan</h1>
            <p>Pantau perkembangan seluruh laporan dan tugaskan petugas penanggung jawab.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            @include('partials.complaint-filters', ['action' => route('admin.complaints.index'), 'officers' => $officers])
        </div>
    </div>

    <div class="card">
        @include('partials.complaint-table', ['complaints' => $complaints, 'showRoute' => 'admin.complaints.show'])
    </div>
@endsection
