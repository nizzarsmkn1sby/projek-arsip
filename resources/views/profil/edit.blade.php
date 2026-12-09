@extends('layouts.app')

@section('title', 'Profil & Keamanan Akun')
@section('page_title', 'Profil & Keamanan Akun')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-vcard me-2 text-primary"></i>Informasi Profil</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control bg-light" value="{{ $user->username }}" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label fw-semibold">Jabatan / Unit Kerja</label>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hak Akses</label>
                        <div>
                            <span class="badge {{ $user->isAdmin() ? 'bg-primary' : 'bg-success' }} text-uppercase">{{ $user->role }}</span>
                            <span class="badge bg-light text-dark border ms-1">Login terakhir: {{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Baru saja' }}</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-touch">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-key-fill me-2 text-warning"></i>Ubah Kata Sandi</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                            <button class="btn btn-outline-secondary" type="button" data-toggle-password="current_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold">Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="password" required>
                            <button class="btn btn-outline-secondary" type="button" data-toggle-password="new_password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimal 8 karakter dengan kombinasi huruf dan angka.</div>
                    </div>
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password_confirmation" name="password_confirmation" required>
                            <button class="btn btn-outline-secondary" type="button" data-toggle-password="new_password_confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning fw-semibold btn-touch">
                        <i class="bi bi-shield-lock me-1"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
