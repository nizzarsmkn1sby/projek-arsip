@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Pengarsipan')

@section('content')
@php
    $hour = (int) now()->format('G');
    $sapaan = match (true) {
        $hour >= 4 && $hour < 11 => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };
@endphp

{{-- Welcome & Instant Archive Search --}}
<div class="card hero-welcome mb-4 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-7">
                <span class="badge bg-white bg-opacity-25 text-white mb-2">
                    <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                </span>
                <h2 class="h4 fw-bold mb-1">{{ $sapaan }}, {{ auth()->user()->name }}!</h2>
                <p class="mb-0 text-white text-opacity-75 small">
                    Kelola pencatatan, pencarian, pengunduhan, dan pemulihan arsip surat masuk &amp; keluar dengan mudah dan aman.
                </p>
            </div>
            <div class="col-12 col-lg-5">
                <form method="GET" action="{{ route('arsip.index') }}" class="d-flex flex-column flex-sm-row gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 text-primary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               name="q"
                               class="form-control"
                               placeholder="Cari cepat nomor surat / nama file..."
                               aria-label="Cari cepat arsip surat">
                    </div>
                    <button type="submit" class="btn btn-light fw-semibold text-primary px-4 flex-shrink-0 btn-touch">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@if($pendingUsersCount > 0)
    <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-exclamation fs-4"></i>
            <span>Terdapat <strong>{{ $pendingUsersCount }} akun pengguna baru</strong> yang menunggu persetujuan Admin.</span>
        </div>
        <a href="{{ route('users.index', ['status' => 'pending']) }}" class="btn btn-sm btn-dark">Tinjau Pendaftaran</a>
    </div>
@endif

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Surat Masuk</div>
                    <div class="fs-2 fw-bold text-primary mt-1">{{ number_format($totalSuratMasuk) }}</div>
                    <a href="{{ route('surat-masuk.index') }}" class="small text-decoration-none">Lihat daftar &rarr;</a>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-inbox-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Surat Keluar</div>
                    <div class="fs-2 fw-bold text-success mt-1">{{ number_format($totalSuratKeluar) }}</div>
                    <a href="{{ route('surat-keluar.index') }}" class="small text-decoration-none text-success">Lihat daftar &rarr;</a>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-send-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Dokumen</div>
                    <div class="fs-2 fw-bold text-dark mt-1">{{ number_format($totalDokumen) }}</div>
                    <a href="{{ route('arsip.index') }}" class="small text-decoration-none text-secondary">Kelola arsip &rarr;</a>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-files"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Kategori / Sampah</div>
                    <div class="fs-2 fw-bold text-warning mt-1">{{ number_format($totalKategori) }} <span class="fs-6 text-muted fw-normal">/ {{ $totalTrash }} terhapus</span></div>
                    <a href="{{ route('arsip.index', ['status' => 'terhapus']) }}" class="small text-decoration-none text-warning-emphasis">Pemulihan arsip &rarr;</a>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-folder-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions on Mobile & Desktop --}}
<div class="d-grid d-sm-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary btn-touch">
        <i class="bi bi-plus-lg"></i> Tambah Surat Masuk
    </a>
    <a href="{{ route('surat-keluar.create') }}" class="btn btn-success btn-touch">
        <i class="bi bi-plus-lg"></i> Tambah Surat Keluar
    </a>
    <a href="{{ route('arsip.index') }}" class="btn btn-outline-secondary btn-touch">
        <i class="bi bi-search"></i> Cari &amp; Filter Arsip
    </a>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 fw-bold mb-0">Statistik Surat Masuk &amp; Keluar per Bulan</h2>
                    <small class="text-muted">Tahun {{ $selectedYear }}</small>
                </div>
                <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-2">
                    <label for="tahun" class="small text-muted mb-0">Tahun:</label>
                    <select id="tahun" name="tahun" class="form-select form-select-sm" style="width: auto;">
                        @foreach($tahunOptions as $yr)
                            <option value="{{ $yr }}" @selected((int)$yr === $selectedYear)>{{ $yr }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Terapkan</button>
                </form>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyChartCanvas" aria-label="Grafik surat masuk dan surat keluar bulanan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Distribusi Dokumen per Kategori</h2>
                <small class="text-muted">Gabungan surat masuk &amp; keluar</small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChartCanvas" aria-label="Grafik jumlah dokumen per kategori"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Category Breakdown & Recent Activities --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Jumlah Dokumen Berdasarkan Kategori</h2>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-secondary">Kelola</a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Keluar</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $kat)
                                <tr>
                                    <td>
                                        <a href="{{ route('arsip.index', ['kategori_id' => $kat->id]) }}" class="text-decoration-none text-dark d-inline-flex align-items-center">
                                            <span class="badge badge-soft-{{ $kat->warna }} me-2">{{ $kat->kode ?: '-' }}</span>
                                            <span class="fw-medium">{{ $kat->nama_kategori }}</span>
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $kat->surat_masuk_count }}</td>
                                    <td class="text-center">{{ $kat->surat_keluar_count }}</td>
                                    <td class="text-end fw-bold">{{ $kat->total_dokumen }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Aktivitas Terbaru Pengguna</h2>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('aktivitas.index') }}" class="btn btn-sm btn-outline-secondary">Semua Log</a>
                @endif
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentActivities as $act)
                    <div class="list-group-item py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="small">
                                <span class="badge bg-light text-dark border me-1">{{ strtoupper($act->aksi) }}</span>
                                <span class="fw-semibold">{{ $act->user?->name ?? 'Sistem' }}</span>
                                <span class="text-muted d-block d-sm-inline ms-sm-1 text-break-word">{{ $act->deskripsi }}</span>
                            </div>
                            <small class="text-muted flex-shrink-0" style="font-size: 0.8rem;">
                                {{ $act->created_at?->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">Belum ada aktivitas tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Latest Incoming & Outgoing Summary --}}
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-inbox text-primary me-1"></i> Surat Masuk Terbaru</h2>
                <a href="{{ route('surat-masuk.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentMasuk as $item)
                    <a href="{{ route('surat-masuk.show', $item->id) }}" class="list-group-item list-group-item-action py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-width-0">
                                <div class="fw-semibold small text-truncate">{{ $item->nama_file }}</div>
                                <small class="text-muted">{{ $item->nomor_surat }} &middot; {{ $item->kategori?->nama_kategori }}</small>
                            </div>
                            <small class="text-muted flex-shrink-0">{{ $item->tanggal_masuk?->format('d/m/Y') }}</small>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">Belum ada surat masuk.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-send text-success me-1"></i> Surat Keluar Terbaru</h2>
                <a href="{{ route('surat-keluar.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentKeluar as $item)
                    <a href="{{ route('surat-keluar.show', $item->id) }}" class="list-group-item list-group-item-action py-2 px-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-width-0">
                                <div class="fw-semibold small text-truncate">{{ $item->nama_file }}</div>
                                <small class="text-muted">{{ $item->nomor_surat }} &middot; {{ $item->kategori?->nama_kategori }}</small>
                            </div>
                            <small class="text-muted flex-shrink-0">{{ $item->tanggal_keluar?->format('d/m/Y') }}</small>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small">Belum ada surat keluar.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="chart-data-monthly">@json($monthlyChart)</script>
<script type="application/json" id="chart-data-category">@json($categoryChart)</script>
@endsection
