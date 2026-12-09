@extends('layouts.guest')

@section('title', 'Masuk — ' . ($appSettings['nama_aplikasi'] ?? 'E-Arsip Surat'))
@section('main_class', 'auth-fullscreen')

@section('content')
<div class="row g-0 auth-fullscreen-row">
    {{-- Left Brand Panel --}}
    <div class="col-12 col-lg-6 auth-brand-panel p-4 p-md-5 d-flex flex-column justify-content-between">
        <div class="auth-brand-inner my-auto py-lg-3">
            <div class="d-flex align-items-center gap-3 mb-3 mb-lg-4">
                <div class="sidebar-brand-icon" style="width: 3.5rem; height: 3.5rem; font-size: 1.65rem;">
                    <i class="bi bi-archive-fill"></i>
                </div>
                <div class="min-width-0">
                    <div class="h4 fw-bold mb-0 text-white text-truncate">{{ $appSettings['nama_aplikasi'] ?? 'E-Arsip Surat' }}</div>
                    <div class="text-white text-opacity-75 small text-truncate">{{ $appSettings['nama_instansi'] ?? 'Sekretariat Tata Usaha' }}</div>
                </div>
            </div>

            <h2 class="h3 fw-bold text-white mb-2">Pengelolaan Arsip Digital Terpadu</h2>
            <p class="text-white text-opacity-75 mb-0 mb-lg-4">
                {{ $appSettings['subjudul_instansi'] ?? 'Sistem Informasi Pengarsipan Surat Masuk & Surat Keluar' }}
            </p>

            <div class="d-none d-lg-grid gap-3 mt-4">
                <div class="auth-feature-pill d-flex align-items-center gap-3">
                    <i class="bi bi-shield-lock-fill fs-4 text-info flex-shrink-0"></i>
                    <div>
                        <div class="fw-semibold">Penyimpanan Privat &amp; Terproteksi</div>
                        <div class="small text-white text-opacity-75">Validasi berkas ketat, enkripsi sandi, dan kontrol akses peran.</div>
                    </div>
                </div>
                <div class="auth-feature-pill d-flex align-items-center gap-3">
                    <i class="bi bi-search fs-4 text-warning flex-shrink-0"></i>
                    <div>
                        <div class="fw-semibold">Pencarian Cepat &amp; Pemulihan Arsip</div>
                        <div class="small text-white text-opacity-75">Filter nomor surat, kategori, periode, dan pemulihan soft delete.</div>
                    </div>
                </div>
                <div class="auth-feature-pill d-flex align-items-center gap-3">
                    <i class="bi bi-phone fs-4 text-success flex-shrink-0"></i>
                    <div>
                        <div class="fw-semibold">Responsif di Laptop, PC, Tablet &amp; HP</div>
                        <div class="small text-white text-opacity-75">Nyaman diakses dari komputer kantor, Android, dan iPhone.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-brand-inner d-none d-lg-block pt-3 border-top border-white border-opacity-10 small text-white text-opacity-75">
            &copy; {{ date('Y') }} {{ $appSettings['nama_instansi'] ?? 'Sistem Pengarsipan Surat' }}
        </div>
    </div>

    {{-- Right Login Form Panel --}}
    <div class="col-12 col-lg-6 auth-form-panel p-3 p-sm-4 p-lg-5 d-flex align-items-center justify-content-center">
        <div class="auth-form-box p-4 p-sm-5">
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Masuk ke Akun Anda</h1>
                <p class="text-muted mb-0">Masukkan username atau email beserta kata sandi untuk mengelola arsip surat.</p>
            </div>

            @include('layouts.partials.alerts')

            <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="login" class="form-label fw-semibold">Username atau Email</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text"
                               class="form-control @error('login') is-invalid @enderror"
                               id="login"
                               name="login"
                               value="{{ old('login') }}"
                               placeholder="Masukkan username atau email"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="login_password" class="form-label fw-semibold">Kata Sandi</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-shield-lock"></i></span>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="login_password"
                               name="password"
                               placeholder="Masukkan kata sandi"
                               autocomplete="current-password"
                               required>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="login_password" aria-label="Tampilkan Kata Sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat sesi saya</label>
                    </div>
                    <span class="small text-muted"><i class="bi bi-lock-fill text-success me-1"></i>Koneksi Terproteksi</span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-semibold btn-touch">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Sistem
                </button>
            </form>

            @if(!empty($appSettings['registrasi_terbuka']))
                <div class="text-center mt-4 pt-3 border-top">
                    <span class="text-muted">Belum memiliki akun petugas?</span>
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none ms-1">Daftar Akun Baru</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
