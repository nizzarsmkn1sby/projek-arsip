@extends('layouts.app')

@section('title', 'Backup Database')
@section('page_title', 'Backup Database MySQL')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-database-fill-add me-1 text-primary"></i> Buat Backup Baru</h2>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Backup dibuat dalam format standar <code>.sql</code> lengkap dengan struktur tabel, relasi foreign key, dan seluruh data agar dapat diimpor langsung ke phpMyAdmin atau server hosting.
                </p>
                <form method="POST" action="{{ route('backups.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Catatan Backup</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Contoh: Backup rutin mingguan">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-touch">
                        <i class="bi bi-cloud-arrow-down-fill me-1"></i> Generate Backup SQL Sekarang
                    </button>
                </form>

                <hr>
                <div class="small text-muted">
                    <div class="fw-semibold text-dark mb-1"><i class="bi bi-shield-lock text-success me-1"></i> Keamanan Penyimpanan</div>
                    Berkas SQL disimpan di direktori privat (<code>storage/app/private/backups</code>) dan hanya dapat diunduh oleh Administrator terautentikasi.
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Riwayat File Backup Database</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-uppercase text-muted">
                            <tr>
                                <th>File Backup</th>
                                <th>Tabel / Ukuran</th>
                                <th>Dibuat Oleh</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($backups as $b)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-break-word">{{ $b->nama_file }}</div>
                                        <small class="text-muted">{{ $b->keterangan }}</small>
                                        <div class="font-monospace text-muted" style="font-size: 0.78rem;">SHA-256: {{ substr($b->checksum_sha256, 0, 20) }}...</div>
                                    </td>
                                    <td>
                                        <div>{{ $b->jumlah_tabel }} tabel</div>
                                        <small class="text-muted">{{ $b->formattedFileSize() }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $b->creator?->name ?? 'Sistem' }}</div>
                                        <small class="text-muted">{{ $b->created_at?->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('backups.download', $b->id) }}" class="btn btn-sm btn-success">
                                                <i class="bi bi-download"></i> Unduh
                                            </a>
                                            <form method="POST" action="{{ route('backups.destroy', $b->id) }}" data-confirm="Hapus file backup '{{ $b->nama_file }}'?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada backup database yang dibuat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-block d-md-none p-3">
                    @forelse($backups as $b)
                        <div class="mobile-archive-card">
                            <div class="fw-bold small text-break-word">{{ $b->nama_file }}</div>
                            <div class="small text-muted mb-2">
                                {{ $b->jumlah_tabel }} tabel &middot; {{ $b->formattedFileSize() }} &middot; {{ $b->created_at?->format('d/m/Y H:i') }}
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('backups.download', $b->id) }}" class="btn btn-sm btn-success btn-touch flex-fill">Unduh SQL</a>
                                <form method="POST" action="{{ route('backups.destroy', $b->id) }}" class="flex-fill d-grid" data-confirm="Hapus backup?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-touch">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada backup database.</div>
                    @endforelse
                </div>
            </div>
        </div>

        @if($backups->hasPages())
            <div class="mt-3 d-flex justify-content-center">{{ $backups->links() }}</div>
        @endif
    </div>
</div>
@endsection
