@extends('layouts.app')

@section('title', 'Manajemen Folder / Kategori')
@section('page_title', 'Manajemen Folder / Kategori')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-folder-plus me-1 text-primary"></i> Tambah Kategori Baru</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Surat Edaran" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="kode" class="form-label fw-semibold">Kode Singkat</label>
                            <input type="text" class="form-control text-uppercase" id="kode" name="kode" value="{{ old('kode') }}" maxlength="20" placeholder="Contoh: SE">
                        </div>
                        <div class="col-6">
                            <label for="warna" class="form-label fw-semibold">Warna Badge</label>
                            <select class="form-select" id="warna" name="warna">
                                @foreach($colors as $color)
                                    <option value="{{ $color }}" @selected(old('warna', 'primary') === $color)>{{ ucfirst($color) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Keterangan cakupan dokumen kategori ini...">{{ old('deskripsi') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-touch">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Daftar Folder / Kategori Arsip ({{ $kategoris->count() }})</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Keluar</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $kat)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge badge-soft-{{ $kat->warna }}">{{ $kat->kode ?: 'KAT' }}</span>
                                            <div>
                                                <div class="fw-semibold">{{ $kat->nama_kategori }}</div>
                                                <small class="text-muted text-break-word">{{ $kat->deskripsi ?: '-' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-semibold">{{ $kat->surat_masuk_count }}</td>
                                    <td class="text-center fw-semibold">{{ $kat->surat_keluar_count }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $kat->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $kat->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditKategori"
                                                    data-edit-kategori="1"
                                                    data-action="{{ route('kategori.update', $kat->id) }}"
                                                    data-nama="{{ $kat->nama_kategori }}"
                                                    data-kode="{{ $kat->kode }}"
                                                    data-warna="{{ $kat->warna }}"
                                                    data-deskripsi="{{ $kat->deskripsi }}"
                                                    data-active="{{ $kat->is_active ? '1' : '0' }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" data-confirm="Hapus kategori '{{ $kat->nama_kategori }}'?">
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
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="d-block d-md-none p-3">
                    @foreach($kategoris as $kat)
                        <div class="mobile-archive-card">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-soft-{{ $kat->warna }}">{{ $kat->kode ?: 'KAT' }}</span>
                                <span class="badge {{ $kat->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $kat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <div class="fw-bold">{{ $kat->nama_kategori }}</div>
                            <p class="small text-muted mb-2">{{ $kat->deskripsi ?: '-' }}</p>
                            <div class="small mb-2">Masuk: <strong>{{ $kat->surat_masuk_count }}</strong> &middot; Keluar: <strong>{{ $kat->surat_keluar_count }}</strong></div>
                            <div class="d-flex gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-outline-warning btn-touch flex-fill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditKategori"
                                        data-edit-kategori="1"
                                        data-action="{{ route('kategori.update', $kat->id) }}"
                                        data-nama="{{ $kat->nama_kategori }}"
                                        data-kode="{{ $kat->kode }}"
                                        data-warna="{{ $kat->warna }}"
                                        data-deskripsi="{{ $kat->deskripsi }}"
                                        data-active="{{ $kat->is_active ? '1' : '0' }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" class="flex-fill d-grid" data-confirm="Hapus kategori '{{ $kat->nama_kategori }}'?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-touch">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditKategori" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h6 fw-bold" id="modalEditKategoriLabel">Edit Kategori Arsip</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_kategori" class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="edit_kode" class="form-label fw-semibold">Kode</label>
                            <input type="text" class="form-control text-uppercase" id="edit_kode" name="kode" maxlength="20">
                        </div>
                        <div class="col-6">
                            <label for="edit_warna" class="form-label fw-semibold">Warna</label>
                            <select class="form-select" id="edit_warna" name="warna">
                                @foreach($colors as $color)
                                    <option value="{{ $color }}">{{ ucfirst($color) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                        <label class="form-check-label" for="edit_is_active">Kategori Aktif (tampil di pilihan entry surat)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
