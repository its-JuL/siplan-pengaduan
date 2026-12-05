@extends('layouts.app')
@section('title', 'Pengelolaan Laporan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengelolaan Laporan</h1>
            <p>Cari, filter, dan tindak lanjuti laporan pengaduan yang masuk.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            @include('partials.complaint-filters', ['action' => route('petugas.complaints.index'), 'assignedMine' => true])
        </div>
    </div>

    <div class="card">
        @include('partials.complaint-table', ['complaints' => $complaints, 'showRoute' => 'petugas.complaints.show'])
    </div>
@endsection
