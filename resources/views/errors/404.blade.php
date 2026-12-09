@extends('layouts.guest')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="auth-card p-4 p-md-5 text-center">
    <div class="text-primary display-3 mb-2"><i class="bi bi-search"></i></div>
    <h1 class="h4 fw-bold mb-2">404 &mdash; Halaman Tidak Ditemukan</h1>
    <p class="text-muted small mb-4">Dokumen atau halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-touch">Kembali ke Dashboard</a>
</div>
@endsection
