@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')
@section('page_title', 'Riwayat Aktivitas Sistem')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('aktivitas.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label for="q" class="form-label small fw-semibold mb-1">Kata Kunci</label>
                <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $q }}" placeholder="Cari deskripsi aktivitas...">
            </div>
            <div class="col-6 col-md-3">
                <label for="user_id" class="form-label small fw-semibold mb-1">Pengguna</label>
                <select class="form-select form-select-sm" id="user_id" name="user_id">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected((string)$userId === (string)$u->id)>{{ $u->name }} ({{ $u->username }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="modul" class="form-label small fw-semibold mb-1">Modul</label>
                <select class="form-select form-select-sm" id="modul" name="modul">
                    <option value="">Semua Modul</option>
                    @foreach($modulOptions as $m)
                        <option value="{{ $m }}" @selected($modul === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="aksi" class="form-label small fw-semibold mb-1">Aksi</label>
                <select class="form-select form-select-sm" id="aksi" name="aksi">
                    <option value="">Semua Aksi</option>
                    @foreach($aksiOptions as $a)
                        <option value="{{ $a }}" @selected($aksi === $a)>{{ strtoupper($a) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="tanggal" class="form-label small fw-semibold mb-1">Tanggal</label>
                <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal" value="{{ $tanggal }}">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 btn-touch">Filter Log</button>
                <a href="{{ route('aktivitas.index') }}" class="btn btn-outline-secondary btn-sm px-3 btn-touch">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card d-none d-md-block">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover small align-middle mb-0">
                <thead class="table-light text-uppercase text-muted">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Modul / Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $act)
                        <tr>
                            <td class="text-nowrap">{{ $act->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $act->user?->name ?? 'Sistem' }}</div>
                                <small class="text-muted">{{ $act->user ? '@' . $act->user->username : '-' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ strtoupper($act->aksi) }}</span>
                                <small class="text-muted d-block">{{ $act->modul }}</small>
                            </td>
                            <td class="text-break-word">{{ $act->deskripsi }}</td>
                            <td class="font-monospace">{{ $act->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada aktivitas ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-block d-md-none">
    @forelse($activities as $act)
        <div class="mobile-archive-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="badge bg-light text-dark border">{{ strtoupper($act->aksi) }} &middot; {{ $act->modul }}</span>
                <small class="text-muted">{{ $act->created_at?->format('d/m/Y H:i') }}</small>
            </div>
            <div class="fw-semibold small">{{ $act->user?->name ?? 'Sistem' }}</div>
            <p class="small text-muted mb-1 text-break-word">{{ $act->deskripsi }}</p>
            <small class="font-monospace text-muted">IP: {{ $act->ip_address }}</small>
        </div>
    @empty
        <div class="card p-4 text-center text-muted">Tidak ada aktivitas ditemukan.</div>
    @endforelse
</div>

@if($activities->hasPages())
    <div class="mt-3 d-flex justify-content-center">{{ $activities->links() }}</div>
@endif
@endsection
