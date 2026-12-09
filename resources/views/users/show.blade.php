@extends('layouts.app')

@section('title', 'Detail & Aktivitas Pengguna')
@section('page_title', 'Aktivitas Pengguna: ' . $user->name)

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between gap-2">
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm btn-touch">
        <i class="bi bi-pencil-square me-1"></i> Edit Akun
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                <div class="text-muted small mb-3">{{ '@' . $user->username }} &middot; {{ $user->email }}</div>
                <div class="d-flex gap-2 mb-3">
                    <span class="badge {{ $user->isAdmin() ? 'bg-primary' : 'bg-info text-dark' }} text-uppercase">{{ $user->role }}</span>
                    <span class="badge {{ $user->status === 'active' ? 'bg-success' : ($user->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
                <dl class="row small mb-0 g-2">
                    <dt class="col-5 text-muted">Jabatan</dt>
                    <dd class="col-7">{{ $user->jabatan ?: '-' }}</dd>
                    <dt class="col-5 text-muted">Surat Masuk</dt>
                    <dd class="col-7">{{ $stats['surat_masuk'] }} dokumen</dd>
                    <dt class="col-5 text-muted">Surat Keluar</dt>
                    <dd class="col-7">{{ $stats['surat_keluar'] }} dokumen</dd>
                    <dt class="col-5 text-muted">Total Log</dt>
                    <dd class="col-7">{{ $stats['aktivitas'] }} aktivitas</dd>
                    <dt class="col-5 text-muted">Login Terakhir</dt>
                    <dd class="col-7">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Belum pernah' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Riwayat Aktivitas Pengguna</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Aksi / Modul</th>
                                <th>Deskripsi</th>
                                <th>IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $act)
                                <tr>
                                    <td class="text-nowrap">{{ $act->created_at?->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ strtoupper($act->aksi) }}</span>
                                        <small class="text-muted d-block">{{ $act->modul }}</small>
                                    </td>
                                    <td class="text-break-word">{{ $act->deskripsi }}</td>
                                    <td class="font-monospace">{{ $act->ip_address }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-block d-md-none p-3">
                    @forelse($activities as $act)
                        <div class="mobile-archive-card">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-dark border">{{ strtoupper($act->aksi) }} &middot; {{ $act->modul }}</span>
                                <small class="text-muted">{{ $act->created_at?->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="small mb-1 text-break-word">{{ $act->deskripsi }}</p>
                            <small class="font-monospace text-muted">IP: {{ $act->ip_address }}</small>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada aktivitas tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
        @if($activities->hasPages())
            <div class="mt-3 d-flex justify-content-center">{{ $activities->links() }}</div>
        @endif
    </div>
</div>
@endsection
