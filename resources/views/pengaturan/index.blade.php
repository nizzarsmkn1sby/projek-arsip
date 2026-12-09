@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-sliders me-1 text-primary"></i> Konfigurasi Identitas &amp; Keamanan Sistem</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama_aplikasi" class="form-label fw-semibold">Nama Aplikasi</label>
                            <input type="text" class="form-control" id="nama_aplikasi" name="nama_aplikasi" value="{{ old('nama_aplikasi', $settings['nama_aplikasi']) }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="nama_instansi" class="form-label fw-semibold">Nama Instansi / Organisasi</label>
                            <input type="text" class="form-control" id="nama_instansi" name="nama_instansi" value="{{ old('nama_instansi', $settings['nama_instansi']) }}" required>
                        </div>
                        <div class="col-12">
                            <label for="subjudul_instansi" class="form-label fw-semibold">Subjudul Aplikasi</label>
                            <input type="text" class="form-control" id="subjudul_instansi" name="subjudul_instansi" value="{{ old('subjudul_instansi', $settings['subjudul_instansi']) }}">
                        </div>
                        <div class="col-12">
                            <label for="alamat_instansi" class="form-label fw-semibold">Alamat Instansi</label>
                            <input type="text" class="form-control" id="alamat_instansi" name="alamat_instansi" value="{{ old('alamat_instansi', $settings['alamat_instansi']) }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="maksimal_upload_mb" class="form-label fw-semibold">Batas Maksimal Upload File (MB)</label>
                            <input type="number" class="form-control" id="maksimal_upload_mb" name="maksimal_upload_mb" min="1" max="50" value="{{ old('maksimal_upload_mb', $settings['maksimal_upload_mb']) }}" required>
                            <div class="form-text">Rentang yang diizinkan: 1 MB – 50 MB (sesuaikan juga <code>upload_max_filesize</code> PHP pada server).</div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h3 class="h6 fw-bold mb-3">Kebijakan Registrasi &amp; Keamanan</h3>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="registrasi_terbuka" name="registrasi_terbuka" value="1" @checked($settings['registrasi_terbuka'] === '1')>
                        <label class="form-check-label fw-semibold" for="registrasi_terbuka">Aktifkan Halaman Pendaftaran Mandiri</label>
                        <div class="form-text">Jika dinonaktifkan, hanya Admin yang dapat membuat akun baru melalui menu Manajemen Pengguna.</div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="wajib_persetujuan_admin" name="wajib_persetujuan_admin" value="1" @checked($settings['wajib_persetujuan_admin'] === '1')>
                        <label class="form-check-label fw-semibold" for="wajib_persetujuan_admin">Wajib Persetujuan Admin untuk Akun Baru (Direkomendasikan)</label>
                        <div class="form-text">Pendaftar baru berstatus <em>Pending</em> dan tidak dapat login sampai disetujui oleh Admin.</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-touch px-4">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-shield-check text-success me-1"></i> Status Lingkungan Server</h2>
            </div>
            <div class="card-body small">
                <dl class="row g-2 mb-0">
                    <dt class="col-5 text-muted">Environment</dt>
                    <dd class="col-7"><span class="badge {{ app()->isProduction() ? 'bg-success' : 'bg-warning text-dark' }}">{{ app()->environment() }}</span></dd>

                    <dt class="col-5 text-muted">Debug Mode</dt>
                    <dd class="col-7"><span class="badge {{ config('app.debug') ? 'bg-danger' : 'bg-success' }}">{{ config('app.debug') ? 'ON (Dev)' : 'OFF (Aman)' }}</span></dd>

                    <dt class="col-5 text-muted">APP_URL</dt>
                    <dd class="col-7 text-break-word">{{ config('app.url') }}</dd>

                    <dt class="col-5 text-muted">PHP Version</dt>
                    <dd class="col-7">{{ PHP_VERSION }}</dd>

                    <dt class="col-5 text-muted">Laravel</dt>
                    <dd class="col-7">{{ app()->version() }}</dd>

                    <dt class="col-5 text-muted">Storage Disk</dt>
                    <dd class="col-7"><code>{{ config('arsip.storage_disk') }}</code> (Privat)</dd>

                    <dt class="col-5 text-muted">Session Driver</dt>
                    <dd class="col-7"><code>{{ config('session.driver') }}</code></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
