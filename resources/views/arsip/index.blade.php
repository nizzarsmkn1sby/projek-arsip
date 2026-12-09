@extends('layouts.app')

@section('title', 'Pengelolaan & Pencarian Arsip')
@section('page_title', 'Pengelolaan & Pencarian Arsip')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $hasActiveFilters = collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty() || $jenis !== 'semua';
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <ul class="nav nav-pills flex-fill flex-md-grow-0 gap-1">
        <li class="nav-item flex-fill flex-md-grow-0">
            <a class="nav-link text-center {{ $status === 'aktif' ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route('arsip.index', ['jenis' => $jenis]) }}">
                <i class="bi bi-archive me-1"></i> Arsip Aktif
            </a>
        </li>
        <li class="nav-item flex-fill flex-md-grow-0">
            <a class="nav-link text-center {{ $status === 'terhapus' ? 'active bg-danger border-danger' : 'bg-white border text-dark' }}"
               href="{{ route('arsip.index', ['status' => 'terhapus', 'jenis' => $jenis]) }}">
                <i class="bi bi-arrow-repeat me-1"></i> Pemulihan Arsip Terhapus
                <span class="badge {{ $status === 'terhapus' ? 'bg-white text-danger' : 'bg-danger' }} ms-1">{{ $trashTotal }}</span>
            </a>
        </li>
    </ul>

    <div class="d-grid d-sm-flex flex-wrap gap-2 w-100 w-md-auto">
        <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary btn-sm btn-touch">
            <i class="bi bi-plus-lg"></i> Surat Masuk
        </a>
        <a href="{{ route('surat-keluar.create') }}" class="btn btn-success btn-sm btn-touch">
            <i class="bi bi-plus-lg"></i> Surat Keluar
        </a>
    </div>
</div>

{{-- Filter Form --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <span class="fw-semibold small"><i class="bi bi-search me-1 text-primary"></i> Pencarian &amp; Filter Terpadu</span>
        <button class="btn btn-sm btn-outline-secondary d-md-none flex-shrink-0" type="button" data-bs-toggle="collapse" data-bs-target="#arsipFilterCollapse">
            <i class="bi bi-sliders me-1"></i> Filter
        </button>
    </div>
    <div class="collapse {{ $hasActiveFilters ? 'show' : 'd-md-block' }}" id="arsipFilterCollapse">
        <div class="card-body">
            <form method="GET" action="{{ route('arsip.index') }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="jenis" class="form-label small fw-semibold mb-1">Jenis Surat</label>
                        <select class="form-select form-select-sm" id="jenis" name="jenis">
                            <option value="semua" @selected($jenis === 'semua')>Semua Arsip</option>
                            <option value="masuk" @selected($jenis === 'masuk')>Surat Masuk</option>
                            <option value="keluar" @selected($jenis === 'keluar')>Surat Keluar</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="q" class="form-label small fw-semibold mb-1">Pencarian Umum</label>
                        <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama file, nomor, PJ...">
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="nama_file" class="form-label small fw-semibold mb-1">Nama File</label>
                        <input type="text" class="form-control form-control-sm" id="nama_file" name="nama_file" value="{{ $filters['nama_file'] ?? '' }}">
                    </div>
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="nomor_surat" class="form-label small fw-semibold mb-1">Nomor Surat</label>
                        <input type="text" class="form-control form-control-sm" id="nomor_surat" name="nomor_surat" value="{{ $filters['nomor_surat'] ?? '' }}">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="penanggung_jawab" class="form-label small fw-semibold mb-1">Penanggung Jawab</label>
                        <input type="text" class="form-control form-control-sm" id="penanggung_jawab" name="penanggung_jawab" value="{{ $filters['penanggung_jawab'] ?? '' }}">
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="kategori_id" class="form-label small fw-semibold mb-1">Kategori</label>
                        <select class="form-select form-select-sm" id="kategori_id" name="kategori_id">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" @selected((string)($filters['kategori_id'] ?? '') === (string)$kat->id)>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <label for="tanggal" class="form-label small fw-semibold mb-1">Tanggal Masuk/Keluar</label>
                        <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <label for="bulan" class="form-label small fw-semibold mb-1">Bulan</label>
                        <select class="form-select form-select-sm" id="bulan" name="bulan">
                            <option value="">Semua Bulan</option>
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
                        <i class="bi bi-funnel me-1"></i> Cari Arsip
                    </button>
                    <a href="{{ route('arsip.index', ['status' => $status]) }}" class="btn btn-outline-secondary btn-sm px-3 btn-touch">
                        Reset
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
                        <th>Jenis</th>
                        <th>Nama Dokumen &amp; Nomor</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-end" style="width: 14rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                        @php
                            $prefix = $row->jenis === 'masuk' ? 'surat-masuk' : 'surat-keluar';
                        @endphp
                        <tr>
                            <td>
                                <span class="badge {{ $row->jenis === 'masuk' ? 'bg-primary' : 'bg-success' }}">
                                    {{ $row->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-break-word">{{ $row->nama_file }}</div>
                                <small class="text-muted">{{ $row->nomor_surat }} &middot; {{ $row->file_original_name }}</small>
                            </td>
                            <td>
                                <span class="badge badge-soft-{{ $row->kategori_warna ?? 'secondary' }}">
                                    {{ $row->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="small">{{ \Carbon\Carbon::parse($row->tanggal_arsip)->format('d/m/Y') }}</td>
                            <td class="small">{{ $row->penanggung_jawab }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route($prefix . '.show', $row->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route($prefix . '.download', $row->id) }}" class="btn btn-sm btn-outline-success" title="Unduh">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    @if($status === 'aktif')
                                        <a href="{{ route($prefix . '.edit', $row->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route($prefix . '.destroy', $row->id) }}" class="d-inline" data-confirm="Pindahkan arsip '{{ $row->nama_file }}' ke Sampah?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route($prefix . '.restore', $row->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                            </button>
                                        </form>
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route($prefix . '.force-delete', $row->id) }}" class="d-inline" data-confirm="Hapus permanen arsip beserta file fisiknya?">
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
                                <div class="mb-2">Tidak ada arsip yang cocok dengan filter saat ini.</div>
                                <a href="{{ route('arsip.index', ['status' => $status]) }}" class="btn btn-sm btn-outline-secondary">
                                    Tampilkan Semua Arsip
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mobile Cards --}}
<div class="d-block d-md-none">
    @forelse($items as $row)
        @php
            $prefix = $row->jenis === 'masuk' ? 'surat-masuk' : 'surat-keluar';
        @endphp
        <div class="mobile-archive-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <div class="d-flex align-items-center gap-1 flex-wrap">
                    <span class="badge {{ $row->jenis === 'masuk' ? 'bg-primary' : 'bg-success' }}">
                        {{ $row->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                    </span>
                    <span class="badge badge-soft-{{ $row->kategori_warna ?? 'secondary' }}">{{ $row->nama_kategori ?? '-' }}</span>
                </div>
                <small class="text-muted">{{ \Carbon\Carbon::parse($row->tanggal_arsip)->format('d/m/Y') }}</small>
            </div>
            <h3 class="h6 fw-bold mb-1 text-break-word">{{ $row->nama_file }}</h3>
            <div class="small text-muted mb-2 text-break-word">
                <div>No: {{ $row->nomor_surat }}</div>
                <div>PJ: {{ $row->penanggung_jawab }}</div>
            </div>
            <div class="d-grid gap-2 d-sm-flex flex-wrap pt-2 border-top">
                <a href="{{ route($prefix . '.show', $row->id) }}" class="btn btn-sm btn-outline-primary btn-touch flex-fill">
                    <i class="bi bi-eye"></i> Lihat
                </a>
                <a href="{{ route($prefix . '.download', $row->id) }}" class="btn btn-sm btn-outline-success btn-touch flex-fill">
                    <i class="bi bi-download"></i> Unduh
                </a>
                @if($status === 'aktif')
                    <a href="{{ route($prefix . '.edit', $row->id) }}" class="btn btn-sm btn-outline-warning btn-touch flex-fill">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form method="POST" action="{{ route($prefix . '.destroy', $row->id) }}" class="flex-fill d-grid" data-confirm="Hapus arsip '{{ $row->nama_file }}' ke sampah?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-touch">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route($prefix . '.restore', $row->id) }}" class="flex-fill d-grid">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success btn-touch">
                            <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                        </button>
                    </form>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route($prefix . '.force-delete', $row->id) }}" class="flex-fill d-grid" data-confirm="Hapus permanen arsip dan berkasnya?">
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
        <div class="card p-4 text-center text-muted">Tidak ada arsip ditemukan.</div>
    @endforelse
</div>

@if($items->total() > 0)
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">
            Menampilkan <strong>{{ $items->firstItem() }}</strong>&ndash;<strong>{{ $items->lastItem() }}</strong> dari <strong>{{ $items->total() }}</strong> arsip
        </small>
        @if($items->hasPages())
            <div>{{ $items->links() }}</div>
        @endif
    </div>
@endif
@endsection
