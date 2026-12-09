@extends('layouts.app')

@php
    $routePrefix = $meta['route_prefix'];
    $dateField = $meta['date_field'];
    $monthField = $meta['month_field'];
    $yearField = $meta['year_field'];
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $ext = $item->fileExtension();
@endphp

@section('title', 'Detail ' . $meta['title'])
@section('page_title', 'Detail ' . $meta['title'])

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route($routePrefix . '.index', $item->trashed() ? ['status' => 'terhapus'] : []) }}" class="btn btn-outline-secondary btn-sm btn-touch">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm btn-touch" data-print-page="1">
            <i class="bi bi-printer me-1"></i> Cetak Info
        </button>
        <a href="{{ route($routePrefix . '.download', $item->id) }}" class="btn btn-success btn-sm btn-touch">
            <i class="bi bi-download me-1"></i> Unduh Dokumen
        </a>
        @if(!$item->trashed())
            <a href="{{ route($routePrefix . '.edit', $item->id) }}" class="btn btn-warning btn-sm btn-touch">
                <i class="bi bi-pencil-square me-1"></i> Edit Data
            </a>
            <form method="POST"
                  action="{{ route($routePrefix . '.destroy', $item->id) }}"
                  data-confirm="Pindahkan arsip '{{ $item->nama_file }}' ke Tempat Sampah? Data masih dapat dipulihkan kembali."
                  data-confirm-title="Pindahkan ke Sampah Arsip"
                  data-confirm-btn="Ya, Hapus Sementara">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm btn-touch">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </form>
        @else
            <form method="POST" action="{{ route($routePrefix . '.restore', $item->id) }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm btn-touch">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan Arsip
                </button>
            </form>
        @endif
    </div>
</div>

@if($item->trashed())
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>Dokumen ini berada di <strong>Tempat Sampah Arsip</strong> (dihapus pada {{ $item->deleted_at?->format('d/m/Y H:i') }} oleh {{ $item->deleter?->name ?? 'Sistem' }}).</span>
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Informasi Dokumen</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-sm-5 text-muted">Nama Dokumen</dt>
                    <dd class="col-sm-7 fw-semibold text-break-word">{{ $item->nama_file }}</dd>

                    <dt class="col-sm-5 text-muted">Nomor Surat</dt>
                    <dd class="col-sm-7 text-break-word">{{ $item->nomor_surat }}</dd>

                    <dt class="col-sm-5 text-muted">Kategori / Folder</dt>
                    <dd class="col-sm-7">
                        <span class="badge badge-soft-{{ $item->kategori?->warna ?? 'secondary' }}">
                            {{ $item->kategori?->nama_kategori ?? '-' }}
                        </span>
                    </dd>

                    <dt class="col-sm-5 text-muted">TMT</dt>
                    <dd class="col-sm-7">{{ $item->tmt?->translatedFormat('d F Y') }}</dd>

                    <dt class="col-sm-5 text-muted">Tanggal Surat</dt>
                    <dd class="col-sm-7">{{ $item->tanggal_surat?->translatedFormat('d F Y') }}</dd>

                    <dt class="col-sm-5 text-muted">{{ $meta['date_label'] }}</dt>
                    <dd class="col-sm-7">{{ $item->$dateField?->translatedFormat('d F Y') }}</dd>

                    <dt class="col-sm-5 text-muted">Periode Arsip</dt>
                    <dd class="col-sm-7">{{ $namaBulan[$item->$monthField] ?? $item->$monthField }} {{ $item->$yearField }}</dd>

                    <dt class="col-sm-5 text-muted">Penanggung Jawab</dt>
                    <dd class="col-sm-7">{{ $item->penanggung_jawab }}</dd>

                    <dt class="col-sm-5 text-muted">Berkas Asli</dt>
                    <dd class="col-sm-7 text-break-word">{{ $item->file_original_name }} ({{ strtoupper($ext) }}, {{ $item->formattedFileSize() }})</dd>

                    <dt class="col-sm-5 text-muted">Integritas SHA-256</dt>
                    <dd class="col-sm-7 text-break-word font-monospace" style="font-size: 0.78rem;">{{ $item->file_hash }}</dd>

                    <dt class="col-sm-5 text-muted">Keterangan</dt>
                    <dd class="col-sm-7 text-break-word">{{ $item->keterangan ?: '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Diarsipkan Oleh</dt>
                    <dd class="col-sm-7">{{ $item->creator?->name ?? '-' }} ({{ $item->created_at?->format('d/m/Y H:i') }})</dd>

                    @if($item->updater)
                        <dt class="col-sm-5 text-muted">Diperbarui Oleh</dt>
                        <dd class="col-sm-7">{{ $item->updater->name }} ({{ $item->updated_at?->format('d/m/Y H:i') }})</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Pratinjau Dokumen</h2>
                @if($item->isPreviewable())
                    <a href="{{ route($routePrefix . '.preview', $item->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Penuh
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($ext === 'pdf')
                    <iframe class="preview-frame"
                            src="{{ route($routePrefix . '.preview', $item->id) }}"
                            title="Pratinjau PDF {{ $item->nama_file }}"></iframe>
                @elseif(in_array($ext, ['jpg', 'jpeg', 'png'], true))
                    <div class="text-center bg-light p-3 rounded border">
                        <img src="{{ route($routePrefix . '.preview', $item->id) }}"
                             alt="{{ $item->nama_file }}"
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 62vh;">
                    </div>
                @else
                    <div class="text-center py-5 bg-light rounded border">
                        <i class="bi bi-file-earmark-text display-4 text-primary d-block mb-3"></i>
                        <h3 class="h6 fw-bold">Pratinjau Langsung Tidak Tersedia untuk Format .{{ strtoupper($ext) }}</h3>
                        <p class="small text-muted mb-3">Silakan unduh dokumen untuk membukanya dengan aplikasi perkantoran Anda.</p>
                        <a href="{{ route($routePrefix . '.download', $item->id) }}" class="btn btn-success btn-touch">
                            <i class="bi bi-download me-1"></i> Unduh {{ $item->file_original_name }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
