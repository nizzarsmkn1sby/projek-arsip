@extends('layouts.app')

@section('title', 'Entry Data Surat')
@section('page_title', 'Entry Data Surat')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h6 fw-bold mb-0">Formulir Entry Data Arsip Surat</h2>
                <small class="text-muted">Pilih jenis surat (Surat Masuk atau Surat Keluar) lalu lengkapi detail dokumen.</small>
            </div>
            <div id="entry-type-switcher"
                 class="btn-group w-100 w-md-auto"
                 role="group"
                 aria-label="Pilih Jenis Surat"
                 data-masuk-action="{{ route('surat-masuk.store') }}"
                 data-keluar-action="{{ route('surat-keluar.store') }}">
                <input type="radio" class="btn-check" name="jenis_surat_toggle" id="jenis_masuk" value="masuk" @checked($jenis === 'masuk')>
                <label class="btn btn-outline-primary btn-touch flex-fill" for="jenis_masuk">
                    <i class="bi bi-inbox-fill me-1"></i> Surat Masuk
                </label>

                <input type="radio" class="btn-check" name="jenis_surat_toggle" id="jenis_keluar" value="keluar" @checked($jenis === 'keluar')>
                <label class="btn btn-outline-success btn-touch flex-fill" for="jenis_keluar">
                    <i class="bi bi-send-fill me-1"></i> Surat Keluar
                </label>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="entry-surat-form"
              method="POST"
              action="{{ $jenis === 'keluar' ? route('surat-keluar.store') : route('surat-masuk.store') }}"
              enctype="multipart/form-data">
            @csrf

            @include('surat.partials.form-fields', [
                'item' => null,
                'kategoris' => $kategoris,
                'maxUploadMb' => $maxUploadMb,
                'dateField' => $jenis === 'keluar' ? 'tanggal_keluar' : 'tanggal_masuk',
                'monthField' => $jenis === 'keluar' ? 'bulan_keluar' : 'bulan_masuk',
                'yearField' => $jenis === 'keluar' ? 'tahun_keluar' : 'tahun_masuk',
                'dateLabel' => $jenis === 'keluar' ? 'Tanggal Keluar' : 'Tanggal Masuk',
                'monthLabel' => $jenis === 'keluar' ? 'Bulan Keluar' : 'Bulan Masuk',
                'yearLabel' => $jenis === 'keluar' ? 'Tahun Keluar' : 'Tahun Masuk',
                'dateInputId' => 'entry_tanggal_arsip',
                'monthSelectId' => 'entry_bulan_arsip',
                'yearInputId' => 'entry_tahun_arsip',
                'dateLabelId' => 'entry-date-label',
                'monthLabelId' => 'entry-month-label',
                'yearLabelId' => 'entry-year-label',
            ])

            <div class="d-grid d-sm-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary btn-touch px-4">
                    <i class="bi bi-save me-1"></i> <span id="entry-submit-text">{{ $jenis === 'keluar' ? 'Simpan Surat Keluar' : 'Simpan Surat Masuk' }}</span>
                </button>
                <a href="{{ route('arsip.index') }}" class="btn btn-light border btn-touch">Buka Pengelolaan Arsip</a>
            </div>
        </form>
    </div>
</div>
@endsection
