<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;

class SuratKeluarController extends BaseSuratController
{
    protected function modelClass(): string
    {
        return SuratKeluar::class;
    }

    protected function routePrefix(): string
    {
        return 'surat-keluar';
    }

    protected function moduleKey(): string
    {
        return 'surat_keluar';
    }

    protected function storageSubFolder(): string
    {
        return 'surat-keluar';
    }

    protected function pageTitle(): string
    {
        return 'Surat Keluar';
    }

    protected function dateField(): string
    {
        return 'tanggal_keluar';
    }

    protected function monthField(): string
    {
        return 'bulan_keluar';
    }

    protected function yearField(): string
    {
        return 'tahun_keluar';
    }
}
