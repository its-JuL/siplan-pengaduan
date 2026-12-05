@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Halo, {{ auth()->user()->name }} 👋</h1>
            <p>Pantau perkembangan pengaduan yang telah Anda kirimkan.</p>
        </div>
        <a href="{{ route('pelapor.complaints.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Pengaduan Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><x-stat-card label="Total Pengaduan Saya" :value="$stats['total']" icon="bi-journal-text" tone="teal" :href="route('pelapor.complaints.index')" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Menunggu Verifikasi" :value="$stats['menunggu']" icon="bi-hourglass-split" tone="amber" :href="route('pelapor.complaints.index', ['status' => 'diajukan'])" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Sedang Diproses" :value="$stats['proses']" icon="bi-gear-wide-connected" tone="violet" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Selesai" :value="$stats['selesai']" icon="bi-check2-circle" tone="green" :href="route('pelapor.complaints.index', ['status' => 'selesai'])" :note="$stats['ditolak'] ? $stats['ditolak'].' ditolak' : null" /></div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Pengaduan Terbaru Saya</h2>
            <a href="{{ route('pelapor.complaints.index') }}" class="small">Lihat semua <i class="bi bi-arrow-right-short"></i></a>
        </div>
        @if ($latest->isEmpty())
            <div class="empty">
                <i class="bi bi-megaphone"></i>
                Anda belum pernah membuat pengaduan.
                <div class="mt-3"><a href="{{ route('pelapor.complaints.create') }}" class="btn btn-primary btn-sm">Buat pengaduan pertama</a></div>
            </div>
        @else
            @include('partials.complaint-table', ['complaints' => $latest, 'showRoute' => 'pelapor.complaints.show', 'showReporter' => false, 'showAssignee' => false])
        @endif
    </div>
@endsection
