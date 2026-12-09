@extends('layouts.guest')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="auth-card p-4 p-md-5 text-center">
    <div class="text-danger display-3 mb-2"><i class="bi bi-shield-x"></i></div>
    <h1 class="h4 fw-bold mb-2">403 &mdash; Akses Ditolak</h1>
    <p class="text-muted small mb-4">
        {{ $exception?->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau tindakan ini.' }}
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-touch">Kembali ke Dashboard</a>
</div>
@endsection
