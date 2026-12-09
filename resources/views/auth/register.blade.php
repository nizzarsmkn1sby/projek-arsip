@extends('layouts.guest')

@section('title', 'Pendaftaran Akun — ' . ($appSettings['nama_aplikasi'] ?? 'E-Arsip Surat'))
@section('main_class', 'auth-fullscreen')

@section('content')
<div class="row g-0 auth-fullscreen-row">
    <div class="col-12 col-lg-5 auth-brand-panel p-4 p-md-5 d-flex flex-column justify-content-between">
        <div class="auth-brand-inner my-auto py-lg-3">
            <div class="d-flex align-items-center gap-3 mb-3 mb-lg-4">
                <div class="sidebar-brand-icon" style="width: 3.5rem; height: 3.5rem; font-size: 1.6rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="min-width-0">
                    <div class="h4 fw-bold mb-0 text-white text-truncate">{{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }}</div>
                    <div class="text-white text-opacity-75 small text-truncate">{{ $appSettings['nama_instansi'] ?? 'Sekretariat Tata Usaha' }}</div>
                </div>
            </div>
            <h2 class="h3 fw-bold text-white mb-2">Pendaftaran Akun Petugas</h2>
            <p class="text-white text-opacity-75 mb-3 mb-lg-4">
                Daftarkan akun petugas baru untuk mengelola pencatatan, pencarian, dan penyimpanan dokumen arsip instansi.
            </p>
            <div class="auth-feature-pill small">
                <i class="bi bi-shield-check text-info me-2"></i>
                Demi keamanan produksi, setiap akun baru wajib disetujui oleh Admin sebelum dapat digunakan untuk masuk.
            </div>
        </div>

        <div class="auth-brand-inner d-none d-lg-block pt-3 border-top border-white border-opacity-10">
            <a href="{{ route('login') }}" class="text-white text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke halaman Login
            </a>
        </div>
    </div>

    <div class="col-12 col-lg-7 auth-form-panel p-3 p-sm-4 p-lg-5 d-flex align-items-center justify-content-center">
        <div class="auth-form-box auth-form-box-wide p-4 p-sm-5">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Buat Akun Baru</h1>
                <p class="text-muted mb-0">Lengkapi data diri dan buat kata sandi yang kuat.</p>
            </div>

            @include('layouts.partials.alerts')

            @if(!$registrationOpen)
                <div class="alert alert-warning">
                    <i class="bi bi-shield-exclamation me-2"></i>
                    Pendaftaran mandiri sedang dinonaktifkan oleh Administrator. Silakan hubungi Admin untuk pembuatan akun.
                </div>
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">Kembali ke Halaman Login</a>
            @else
                <form method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="username" name="username" value="{{ old('username') }}" placeholder="contoh: staf_arsip" required>
                            <div class="form-text">Min. 4 karakter (huruf, angka, _ atau -).</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jabatan" class="form-label fw-semibold">Jabatan / Unit</label>
                            <input type="text" class="form-control form-control-lg" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" placeholder="contoh: Staf Tata Usaha">
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email') }}" placeholder="nama@instansi.go.id" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="reg_password" class="form-label fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <input type="password" class="form-control" id="reg_password" name="password" required>
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="reg_password" aria-label="Tampilkan Kata Sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Min. 8 karakter kombinasi huruf &amp; angka.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="reg_password_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <input type="password" class="form-control" id="reg_password_confirmation" name="password_confirmation" required>
                                <button class="btn btn-outline-secondary" type="button" data-toggle-password="reg_password_confirmation" aria-label="Tampilkan Konfirmasi Kata Sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-semibold mt-4 btn-touch">
                        <i class="bi bi-send-check me-2"></i> Kirim Permintaan Pendaftaran
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <span class="text-muted">Sudah memiliki akun aktif?</span>
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1">Login di sini</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
