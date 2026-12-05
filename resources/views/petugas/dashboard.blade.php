@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Halo, {{ auth()->user()->name }} 👋</h1>
            <p>Berikut ringkasan laporan pengaduan yang perlu ditangani.</p>
        </div>
        <a href="{{ route('petugas.complaints.index', ['status' => 'diajukan']) }}" class="btn btn-primary"><i class="bi bi-hourglass-split me-1"></i>Verifikasi Laporan</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><x-stat-card label="Total Laporan Masuk" :value="$stats['total']" icon="bi-inboxes" tone="slate" :href="route('petugas.complaints.index')" :note="$stats['ditolak'].' ditolak'" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Menunggu Verifikasi" :value="$stats['menunggu']" icon="bi-hourglass-split" tone="amber" :href="route('petugas.complaints.index', ['status' => 'diajukan'])" note="Status: Diajukan" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Sedang Diproses" :value="$stats['proses']" icon="bi-gear-wide-connected" tone="violet" note="Diverifikasi s.d. ditindaklanjuti" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Selesai" :value="$stats['selesai']" icon="bi-check2-circle" tone="green" :href="route('petugas.complaints.index', ['status' => 'selesai'])" note="Laporan tuntas" /></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h2><i class="bi bi-hourglass-split me-2 text-muted"></i>Antrean Verifikasi</h2><span class="small text-muted">Terlama lebih dulu</span></div>
                @forelse ($waiting as $c)
                    <a href="{{ route('petugas.complaints.show', $c) }}" class="list-row">
                        <span class="stat-icon tone-amber" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-envelope-paper"></i></span>
                        <span class="flex-grow-1 min-w-0">
                            <span class="cell-title text-truncate">{{ $c->title }}</span>
                            <span class="cell-sub">{{ $c->ticket_number }} · {{ $c->reporter->name }} · {{ $c->submitted_at->diffForHumans() }}</span>
                        </span>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                @empty
                    <div class="empty"><i class="bi bi-check2-all"></i>Tidak ada laporan yang menunggu verifikasi.</div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h2><i class="bi bi-person-check me-2 text-muted"></i>Tugas Saya (Aktif)</h2><a href="{{ route('petugas.complaints.index', ['assigned' => 'me']) }}" class="small">Lihat semua</a></div>
                @forelse ($mine as $c)
                    <a href="{{ route('petugas.complaints.show', $c) }}" class="list-row">
                        <span class="flex-grow-1 min-w-0">
                            <span class="cell-title text-truncate">{{ $c->title }}</span>
                            <span class="cell-sub">{{ $c->ticket_number }} · {{ $c->category->name }}</span>
                        </span>
                        <x-status-badge :status="$c->status" />
                    </a>
                @empty
                    <div class="empty"><i class="bi bi-clipboard"></i>Belum ada laporan aktif yang Anda tangani.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Laporan Terbaru</h2>
            <a href="{{ route('petugas.complaints.index') }}" class="small">Lihat semua <i class="bi bi-arrow-right-short"></i></a>
        </div>
        @include('partials.complaint-table', ['complaints' => $latest, 'showRoute' => 'petugas.complaints.show'])
    </div>
@endsection
