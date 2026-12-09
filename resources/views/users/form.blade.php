@extends('layouts.app')

@php $isEdit = !empty($user); @endphp

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $isEdit ? 'Edit Pengguna: ' . $user->name : 'Tambah Pengguna Baru')

@section('content')
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm btn-touch">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Manajemen Pengguna
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="h6 fw-bold mb-0">{{ $isEdit ? 'Perbarui Akun Pengguna' : 'Buat Akun Pengguna Baru' }}</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $isEdit ? route('users.update', $user->id) : route('users.store') }}">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username ?? '') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label for="jabatan" class="form-label fw-semibold">Jabatan / Unit</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan ?? '') }}">
                </div>
                <div class="col-12 col-md-6">
                    <label for="role" class="form-label fw-semibold">Role Pengguna <span class="text-danger">*</span></label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>User (Petugas Arsip)</option>
                        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin (Akses Penuh)</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="status" class="form-label fw-semibold">Status Akun <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" @selected(old('status', $user->status ?? 'active') === 'active')>Aktif</option>
                        <option value="pending" @selected(old('status', $user->status ?? '') === 'pending')>Menunggu Persetujuan</option>
                        <option value="suspended" @selected(old('status', $user->status ?? '') === 'suspended')>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="user_password" class="form-label fw-semibold">
                        Kata Sandi
                        @if(!$isEdit) <span class="text-danger">*</span> @else <span class="text-muted fw-normal small">(kosongkan jika tidak diubah)</span> @endif
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="user_password" name="password" @if(!$isEdit) required @endif>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="user_password"><i class="bi bi-eye"></i></button>
                    </div>
                    <div class="form-text">Min. 8 karakter kombinasi huruf dan angka.</div>
                </div>
                <div class="col-12 col-md-6">
                    <label for="user_password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="user_password_confirmation" name="password_confirmation" @if(!$isEdit) required @endif>
                        <button class="btn btn-outline-secondary" type="button" data-toggle-password="user_password_confirmation"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary btn-touch px-4">
                    <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-light border btn-touch">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
