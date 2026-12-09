@extends('layouts.guest')

@section('title', '419 — Sesi Kedaluwarsa')

@section('content')
<div class="auth-card p-4 p-md-5 text-center">
    <div class="text-warning display-3 mb-2"><i class="bi bi-clock-history"></i></div>
    <h1 class="h4 fw-bold mb-2">419 &mdash; Sesi Formulir Kedaluwarsa</h1>
    <p class="text-muted small mb-4">Token keamanan halaman telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.</p>
    <a href="{{ route('login') }}" class="btn btn-primary btn-touch">Muat Ulang / Login</a>
</div>
@endsection
