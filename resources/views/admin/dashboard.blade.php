@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard Administrator</h1>
            <p>Ringkasan seluruh aktivitas pengaduan per {{ now()->translatedFormat('d F Y') }}.</p>
        </div>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-primary"><i class="bi bi-inboxes me-1"></i>Lihat Semua Pengaduan</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3"><x-stat-card label="Total Pelapor" :value="$stats['pelapor']" icon="bi-people" tone="teal" :href="route('admin.users.index', ['role' => 'pelapor'])" note="Akun pengguna terdaftar" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Total Petugas" :value="$stats['petugas']" icon="bi-person-badge" tone="blue" :href="route('admin.users.index', ['role' => 'petugas'])" note="Akun petugas aktif" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Total Pengaduan" :value="$stats['total']" icon="bi-inboxes" tone="slate" :href="route('admin.complaints.index')" note="Sejak sistem berjalan" /></div>
        <div class="col-6 col-xl-3"><x-stat-card label="Ditolak" :value="$stats['ditolak']" icon="bi-x-octagon" tone="red" :href="route('admin.complaints.index', ['status' => 'ditolak'])" note="Tidak memenuhi syarat" /></div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><x-stat-card label="Baru Masuk" :value="$stats['baru']" icon="bi-envelope-paper" tone="amber" :href="route('admin.complaints.index', ['status' => 'diajukan'])" note="Menunggu verifikasi petugas" /></div>
        <div class="col-md-4"><x-stat-card label="Sedang Diproses" :value="$stats['proses']" icon="bi-gear-wide-connected" tone="violet" note="Diverifikasi, diproses & ditindaklanjuti" /></div>
        <div class="col-md-4"><x-stat-card label="Selesai" :value="$stats['selesai']" icon="bi-check2-circle" tone="green" :href="route('admin.complaints.index', ['status' => 'selesai'])" :note="$stats['total'] ? round($stats['selesai'] / $stats['total'] * 100).'% dari total pengaduan' : null" /></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><h2>Distribusi Status</h2><span class="small text-muted">{{ $stats['total'] }} pengaduan</span></div>
                <div class="card-body">
                    <div class="stack-bar mb-3">
                        @foreach ($byStatus as $status => $total)
                            @if ($total > 0)
                                <span class="dot-{{ $status }}" style="width: {{ $total / max($stats['total'], 1) * 100 }}%" title="{{ \App\Enums\ComplaintStatus::from($status)->label() }}: {{ $total }}"></span>
                            @endif
                        @endforeach
                    </div>
                    <div class="row g-2 mb-4">
                        @foreach ($byStatus as $status => $total)
                            <div class="col-6 col-md-4 small d-flex align-items-center">
                                <span class="legend-dot dot-{{ $status }}"></span>
                                {{ \App\Enums\ComplaintStatus::from($status)->label() }}
                                <strong class="ms-auto me-3">{{ $total }}</strong>
                            </div>
                        @endforeach
                    </div>
                    <div class="small-caps mb-2">Pengaduan per bulan (6 bulan terakhir)</div>
                    @php $maxTrend = max($trend->max('total'), 1); @endphp
                    <div class="trend">
                        @foreach ($trend as $t)
                            <div class="col-bar">
                                <span class="num">{{ $t['total'] }}</span>
                                <div class="fill" style="height: {{ $t['total'] / $maxTrend * 100 }}%"></div>
                                <span class="lbl">{{ $t['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><h2>Pengaduan per Kategori</h2><a href="{{ route('admin.categories.index') }}" class="small">Kelola</a></div>
                <div class="card-body">
                    @php $maxCat = max($byCategory->max('complaints_count'), 1); @endphp
                    @forelse ($byCategory as $cat)
                        <div class="bar-row">
                            <span class="text-truncate" title="{{ $cat->name }}">{{ $cat->name }}</span>
                            <div class="bar-track"><div class="bar-fill" style="width: {{ $cat->complaints_count / $maxCat * 100 }}%"></div></div>
                            <span class="val">{{ $cat->complaints_count }}</span>
                        </div>
                    @empty
                        <div class="empty"><i class="bi bi-tags"></i>Belum ada kategori.</div>
                    @endforelse

                    <div class="small-caps mt-4 mb-2">Beban kerja petugas</div>
                    @forelse ($officers as $o)
                        <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                            <span class="avatar avatar-sm">{{ $o->initials() }}</span>
                            <span class="fw-semibold small">{{ $o->name }}</span>
                            <span class="ms-auto small"><span class="status-badge status-diproses">{{ $o->active_count }} aktif</span> <span class="status-badge status-selesai">{{ $o->done_count }} selesai</span></span>
                        </div>
                    @empty
                        <div class="small text-muted">Belum ada petugas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Pengaduan Terbaru</h2>
            <a href="{{ route('admin.complaints.index') }}" class="small">Lihat semua <i class="bi bi-arrow-right-short"></i></a>
        </div>
        @include('partials.complaint-table', ['complaints' => $latest, 'showRoute' => 'admin.complaints.show'])
    </div>
@endsection
