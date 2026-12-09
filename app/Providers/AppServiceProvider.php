<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->numbers();
        });

        View::composer('*', function ($view) {
            if ($view->offsetExists('appSettings')) {
                return;
            }

            $view->with('appSettings', [
                'nama_aplikasi' => Pengaturan::getValue('nama_aplikasi', config('app.name', 'E-Arsip Surat')),
                'nama_instansi' => Pengaturan::getValue('nama_instansi', 'Sekretariat Tata Usaha'),
                'subjudul_instansi' => Pengaturan::getValue('subjudul_instansi', 'Sistem Informasi Pengarsipan Surat Masuk & Surat Keluar'),
                'alamat_instansi' => Pengaturan::getValue('alamat_instansi', ''),
                'registrasi_terbuka' => Pengaturan::getValue('registrasi_terbuka', '1') === '1',
                'wajib_persetujuan_admin' => Pengaturan::getValue('wajib_persetujuan_admin', '1') === '1',
                'maksimal_upload_mb' => (int) Pengaturan::getValue('maksimal_upload_mb', 10),
            ]);
        });
    }
}
