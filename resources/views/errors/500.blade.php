@extends('layouts.guest')

@section('title', '500 — Gangguan Server')

@section('content')
<div class="auth-card p-4 p-md-5 text-center">
    <div class="text-danger display-3 mb-2"><i class="bi bi-exclamation-octagon"></i></div>
    <h1 class="h4 fw-bold mb-2">500 &mdash; Terjadi Kesalahan Internal</h1>
    <p class="text-muted small mb-4">Maaf, sistem mengalami kendala sementara. Silakan coba kembali atau hubungi Administrator.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-touch">Kembali ke Dashboard</a>
</div>
@endsection
