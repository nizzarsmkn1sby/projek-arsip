@extends('layouts.app')

@section('title', 'Data ' . $meta['title'])
@section('page_title', 'Data ' . $meta['title'])

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $routePrefix = $meta['route_prefix'];
    $dateField = $meta['date_field'];
    $hasActiveFilters = collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <ul class="nav nav-pills flex-fill flex-md-grow-0 gap-1">
        <li class="nav-item flex-fill flex-md-grow-0">
            <a class="nav-link text-center {{ $status === 'aktif' ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route($routePrefix . '.index') }}">
                <i class="bi bi-folder-check me-1"></i> Arsip Aktif
            </a>
        </li>
        <li class="nav-item flex-fill flex-md-grow-0">
            <a class="nav-link text-center {{ $status === 'terhapus' ? 'active bg-danger border-danger' : 'bg-white border text-dark' }}"
               href="{{ route($routePrefix . '.index', ['status' => 'terhapus']) }}">
                <i class="bi bi-trash3 me-1"></i> Sampah / Pemulihan
                <span class="badge {{ $status === 'terhapus' ? 'bg-white text-danger' : 'bg-danger' }} ms-1">{{ $trashCount }}</span>
            </a>
        </li>
    </ul>

    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-primary btn-touch w-100 w-md-auto">
        <i class="bi bi-plus-circle me-1"></i> Tambah {{ $meta['title'] }}
    </a>
</div>

{{-- Search & Filter Card --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <span class="fw-semibold small"><i class="bi bi-funnel me-1 text-primary"></i> Pencarian &amp; Filter {{ $meta['title'] }}</span>
        <button class="btn btn-sm btn-outline-secondary d-md-none flex-shrink-0" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
            <i class="bi bi-sliders me-1"></i> Filter
        </button>
    </div>
    <div class="collapse {{ $hasActiveFilters ? 'show' : 'd-md-block' }}" id="filterCollapse">
        <div class="card-body">
            <form method="GET" action="{{ route($routePrefix . '.index') }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-md-4">
                        <label for="q" class="form-label small fw-semibold mb-1">Kata Kunci Cepat</label>
                        <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama file, nomor, PJ, atau deskripsi...">
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="nama_file" class="form-label small fw-semibold mb-1">Nama File</label>
                        <input type="text" class="form-control form-control-sm" id="nama_file" name="nama_file" value="{{ $filters['nama_file'] ?? '' }}" placeholder="Cari nama dokumen">
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="nomor_surat" class="form-label small fw-semibold mb-1">Nomor Surat</label>
                        <input type="text" class="form-control form-control-sm" id="nomor_surat" name="nomor_surat" value="{{ $filters['nomor_surat'] ?? '' }}" placeholder="Contoh: 005/UND/...">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="penanggung_jawab" class="form-label small fw-semibold mb-1">Penanggung Jawab</label>
                        <input type="text" class="form-control form-control-sm" id="penanggung_jawab" name="penanggung_jawab" value="{{ $filters['penanggung_jawab'] ?? '' }}" placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="kategori_id" class="form-label small fw-semibold mb-1">Kategori</label>
                        <select class="form-select form-select-sm" id="kategori_id" name="kategori_id">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" @selected((string)($filters['kategori_id'] ?? '') === (string)$kat->id)>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-2">
                        <label for="tanggal" class="form-label small fw-semibold mb-1">{{ $meta['date_label'] }}</label>
                        <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <label for="bulan" class="form-label small fw-semibold mb-1">Bulan</label>
                        <select class="form-select form-select-sm" id="bulan" name="bulan">
                            <option value="">Semua</option>
                            @foreach($namaBulan as $num => $label)
                                <option value="{{ $num }}" @selected((string)($filters['bulan'] ?? '') === (string)$num)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <label for="tahun" class="form-label small fw-semibold mb-1">Tahun</label>
                        <select class="form-select form-select-sm" id="tahun" name="tahun">
                            <option value="">Semua</option>
                            @foreach($tahunOptions as $yr)
                                <option value="{{ $yr }}" @selected((string)($filters['tahun'] ?? '') === (string)$yr)>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-3 btn-touch">
                        <i class="bi bi-search me-1"></i> Terapkan Filter
                    </button>
                    <a href="{{ route($routePrefix . '.index', ['status' => $status]) }}" class="btn btn-outline-secondary btn-sm px-3 btn-touch">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Desktop Table --}}
<div class="card d-none d-md-block">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th style="width: 3rem;">No</th>
                        <th>Nama Dokumen &amp; Nomor Surat</th>
                        <th>Kategori</th>
                        <th>{{ $meta['date_label'] }}</th>
                        <th>TMT</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-end" style="width: 14rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                        <tr>
                            <td class="text-muted small">{{ $items->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-break-word">{{ $item->nama_file }}</div>
                                <div class="small text-muted">
                                    <span class="me-2"><i class="bi bi-hash"></i>{{ $item->nomor_surat }}</span>
                                    <span><i class="bi bi-paperclip"></i>{{ strtoupper($item->fileExtension()) }} ({{ $item->formattedFileSize() }})</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-soft-{{ $item->kategori?->warna ?? 'secondary' }}">
                                    {{ $item->kategori?->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="small">
                                <div>{{ $item->$dateField?->format('d/m/Y') }}</div>
                                <small class="text-muted">{{ $namaBulan[$item->{$meta['month_field']}] ?? '' }} {{ $item->{$meta['year_field']} }}</small>
                            </td>
                            <td class="small">{{ $item->tmt?->format('d/m/Y') }}</td>
                            <td class="small">{{ $item->penanggung_jawab }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    <a href="{{ route($routePrefix . '.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route($routePrefix . '.download', $item->id) }}" class="btn btn-sm btn-outline-success" title="Unduh Dokumen">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    @if($status === 'aktif')
                                        <a href="{{ route($routePrefix . '.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route($routePrefix . '.destroy', $item->id) }}" class="d-inline" data-confirm="Pindahkan arsip '{{ $item->nama_file }}' ke Tempat Sampah?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route($routePrefix . '.restore', $item->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Pulihkan Arsip">
                                                <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                            </button>
                                        </form>
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route($routePrefix . '.force-delete', $item->id) }}" class="d-inline" data-confirm="PERINGATAN: Hapus permanen arsip beserta file fisiknya? Tindakan ini tidak dapat dibatalkan!">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus Permanen">
                                                    <i class="bi bi-x-octagon"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <div class="mb-2">Tidak ada data {{ strtolower($meta['title']) }} ditemukan.</div>
                                @if($status === 'aktif')
                                    <a href="{{ route($routePrefix . '.create') }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah {{ $meta['title'] }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mobile Cards View --}}
<div class="d-block d-md-none">
    @forelse($items as $item)
        <div class="mobile-archive-card shadow-sm">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge badge-soft-{{ $item->kategori?->warna ?? 'secondary' }}">
                    {{ $item->kategori?->nama_kategori ?? '-' }}
                </span>
                <small class="text-muted">{{ $item->$dateField?->format('d/m/Y') }}</small>
            </div>
            <h3 class="h6 fw-bold mb-1 text-break-word">{{ $item->nama_file }}</h3>
            <div class="small text-muted mb-2 text-break-word">
                <div><i class="bi bi-hash me-1"></i>{{ $item->nomor_surat }}</div>
                <div><i class="bi bi-person me-1"></i>PJ: {{ $item->penanggung_jawab }}</div>
                <div><i class="bi bi-calendar-check me-1"></i>TMT: {{ $item->tmt?->format('d/m/Y') }} &middot; {{ strtoupper($item->fileExtension()) }} ({{ $item->formattedFileSize() }})</div>
            </div>
            <div class="d-grid gap-2 d-sm-flex flex-wrap pt-2 border-top">
                <a href="{{ route($routePrefix . '.show', $item->id) }}" class="btn btn-sm btn-outline-primary btn-touch flex-fill">
                    <i class="bi bi-eye"></i> Lihat
                </a>
                <a href="{{ route($routePrefix . '.download', $item->id) }}" class="btn btn-sm btn-outline-success btn-touch flex-fill">
                    <i class="bi bi-download"></i> Unduh
                </a>
                @if($status === 'aktif')
                    <a href="{{ route($routePrefix . '.edit', $item->id) }}" class="btn btn-sm btn-outline-warning btn-touch flex-fill">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form method="POST" action="{{ route($routePrefix . '.destroy', $item->id) }}" class="flex-fill d-grid" data-confirm="Hapus arsip '{{ $item->nama_file }}' ke sampah?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-touch">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route($routePrefix . '.restore', $item->id) }}" class="flex-fill d-grid">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success btn-touch">
                            <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                        </button>
                    </form>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route($routePrefix . '.force-delete', $item->id) }}" class="flex-fill d-grid" data-confirm="Hapus permanen arsip dan berkasnya?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-touch">
                                <i class="bi bi-x-octagon"></i> Permanen
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    @empty
        <div class="card p-4 text-center text-muted">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Tidak ada data {{ strtolower($meta['title']) }} ditemukan.
        </div>
    @endforelse
</div>

@if($items->total() > 0)
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">
            Menampilkan <strong>{{ $items->firstItem() }}</strong>&ndash;<strong>{{ $items->lastItem() }}</strong> dari <strong>{{ $items->total() }}</strong> {{ strtolower($meta['title']) }}
        </small>
        @if($items->hasPages())
            <div>{{ $items->links() }}</div>
        @endif
    </div>
@endif
@endsection
