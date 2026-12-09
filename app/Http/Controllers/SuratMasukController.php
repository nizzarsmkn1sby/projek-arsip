<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;

class SuratMasukController extends BaseSuratController
{
    protected function modelClass(): string
    {
        return SuratMasuk::class;
    }

    protected function routePrefix(): string
    {
        return 'surat-masuk';
    }

    protected function moduleKey(): string
    {
        return 'surat_masuk';
    }

    protected function storageSubFolder(): string
    {
        return 'surat-masuk';
    }

    protected function pageTitle(): string
    {
        return 'Surat Masuk';
    }

    protected function dateField(): string
    {
        return 'tanggal_masuk';
    }

    protected function monthField(): string
    {
        return 'bulan_masuk';
    }

    protected function yearField(): string
    {
        return 'tahun_masuk';
    }
}
