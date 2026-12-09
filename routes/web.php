<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::get('/entry-surat', [ArsipController::class, 'entry'])->name('arsip.entry');
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');

    foreach (['surat-masuk' => SuratMasukController::class, 'surat-keluar' => SuratKeluarController::class] as $prefix => $controller) {
        Route::prefix($prefix)->name($prefix . '.')->group(function () use ($controller) {
            Route::get('/', [$controller, 'index'])->name('index');
            Route::get('/create', [$controller, 'create'])->name('create');
            Route::post('/', [$controller, 'store'])->name('store');
            Route::get('/{id}', [$controller, 'show'])->whereNumber('id')->name('show');
            Route::get('/{id}/edit', [$controller, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [$controller, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{id}', [$controller, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{id}/download', [$controller, 'download'])->whereNumber('id')->name('download');
            Route::get('/{id}/preview', [$controller, 'preview'])->whereNumber('id')->name('preview');
            Route::post('/{id}/restore', [$controller, 'restore'])->whereNumber('id')->name('restore');
            Route::delete('/{id}/force', [$controller, 'forceDelete'])
                ->whereNumber('id')
                ->middleware('role:admin')
                ->name('force-delete');
        });
    }

    Route::middleware('role:admin')->group(function () {
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::resource('users', UserController::class);
        Route::post('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');

        Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');

        Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups', [BackupController::class, 'store'])->name('backups.store');
        Route::get('/backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});
