@extends('layouts.app')

@php
    $isEdit = !empty($item);
    $routePrefix = $meta['route_prefix'];
    $title = ($isEdit ? 'Edit ' : 'Tambah ') . $meta['title'];
@endphp

@section('title', $title)
@section('page_title', $title)

@section('content')
<div class="mb-3">
    <a href="{{ route($routePrefix . '.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Data {{ $meta['title'] }}
    </a>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            <h2 class="h6 fw-bold mb-0">{{ $title }}</h2>
            <small class="text-muted">Seluruh unggahan diperiksa keamanan tipe berkas dan disimpan di storage privat.</small>
        </div>
    </div>
    <div class="card-body">
        <form method="POST"
              action="{{ $isEdit ? route($routePrefix . '.update', $item->id) : route($routePrefix . '.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            @include('surat.partials.form-fields', [
                'item' => $item,
                'kategoris' => $kategoris,
                'maxUploadMb' => $maxUploadMb,
                'dateField' => $meta['date_field'],
                'monthField' => $meta['month_field'],
                'yearField' => $meta['year_field'],
                'dateLabel' => $meta['date_label'],
                'monthLabel' => $meta['month_label'],
                'yearLabel' => $meta['year_label'],
            ])

            <div class="d-grid d-sm-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary btn-touch px-4">
                    <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan ' . $meta['title'] }}
                </button>
                <a href="{{ route($routePrefix . '.index') }}" class="btn btn-light border btn-touch">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
