@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('users.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">Semua</a>
        <a href="{{ route('users.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning bg-white text-dark' }}">
            Menunggu Persetujuan
            @if($pendingCount > 0)
                <span class="badge bg-dark ms-1">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('users.index', ['status' => 'active']) }}" class="btn btn-sm {{ $status === 'active' ? 'btn-success' : 'btn-outline-secondary bg-white' }}">Aktif</a>
        <a href="{{ route('users.index', ['status' => 'suspended']) }}" class="btn btn-sm {{ $status === 'suspended' ? 'btn-danger' : 'btn-outline-secondary bg-white' }}">Nonaktif</a>
    </div>

    <a href="{{ route('users.create') }}" class="btn btn-primary btn-touch">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Pengguna</label>
                <input type="text" class="form-control form-control-sm" id="q" name="q" value="{{ $q }}" placeholder="Nama, username, email, atau jabatan...">
            </div>
            <div class="col-6 col-md-3">
                <label for="role" class="form-label small fw-semibold mb-1">Role</label>
                <select class="form-select form-select-sm" id="role" name="role">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="user" @selected($role === 'user')>User</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="status_filter" class="form-label small fw-semibold mb-1">Status</label>
                <select class="form-select form-select-sm" id="status_filter" name="status">
                    <option value="">Semua</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="suspended" @selected($status === 'suspended')>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill btn-touch">Filter</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Desktop Table --}}
<div class="card d-none d-md-block">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Arsip &amp; Aktivitas</th>
                        <th>Login Terakhir</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <div class="small text-muted">{{ '@' . $u->username }} &middot; {{ $u->email }}</div>
                                @if($u->jabatan)
                                    <small class="text-secondary">{{ $u->jabatan }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $u->isAdmin() ? 'bg-primary' : 'bg-info text-dark' }} text-uppercase">{{ $u->role }}</span>
                            </td>
                            <td>
                                @if($u->status === 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($u->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center small">
                                {{ $u->surat_masuk_count + $u->surat_keluar_count }} surat &middot; {{ $u->aktivitas_count }} log
                            </td>
                            <td class="small text-muted">
                                {{ $u->last_login_at?->format('d/m/Y H:i') ?? 'Belum pernah' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    @if($u->status === 'pending' || $u->status === 'suspended')
                                        <form method="POST" action="{{ route('users.approve', $u->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Setujui & Aktifkan">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>
                                    @elseif($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.suspend', $u->id) }}" class="d-inline" data-confirm="Nonaktifkan akun '{{ $u->username }}'?">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Nonaktifkan">
                                                <i class="bi bi-pause-circle"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('users.show', $u->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Aktivitas Pengguna">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="d-inline" data-confirm="Hapus akun pengguna '{{ $u->username }}'?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mobile Cards --}}
<div class="d-block d-md-none">
    @forelse($users as $u)
        <div class="mobile-archive-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="badge {{ $u->isAdmin() ? 'bg-primary' : 'bg-info text-dark' }} text-uppercase">{{ $u->role }}</span>
                @if($u->status === 'active')
                    <span class="badge bg-success">Aktif</span>
                @elseif($u->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-danger">Nonaktif</span>
                @endif
            </div>
            <div class="fw-bold">{{ $u->name }}</div>
            <div class="small text-muted mb-2">{{ '@' . $u->username }} &middot; {{ $u->email }}</div>
            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                @if($u->status !== 'active')
                    <form method="POST" action="{{ route('users.approve', $u->id) }}" class="flex-fill d-grid">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success btn-touch">Setujui</button>
                    </form>
                @endif
                <a href="{{ route('users.show', $u->id) }}" class="btn btn-sm btn-outline-primary btn-touch flex-fill">Aktivitas</a>
                <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-outline-warning btn-touch flex-fill">Edit</a>
                @if($u->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="flex-fill d-grid" data-confirm="Hapus akun '{{ $u->username }}'?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-touch">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="card p-4 text-center text-muted">Tidak ada pengguna ditemukan.</div>
    @endforelse
</div>

@if($users->hasPages())
    <div class="mt-3 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
@endif
@endsection
