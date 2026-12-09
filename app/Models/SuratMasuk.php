<?php

namespace App\Models;

use App\Models\Concerns\HasArsipDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratMasuk extends Model
{
    use SoftDeletes, HasArsipDocument;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'nama_file',
        'nomor_surat',
        'tmt',
        'tanggal_surat',
        'tanggal_masuk',
        'bulan_masuk',
        'tahun_masuk',
        'penanggung_jawab',
        'kategori_id',
        'keterangan',
        'file_path',
        'file_original_name',
        'file_mime',
        'file_size',
        'file_hash',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected function casts(): array
    {
        return [
            'tmt' => 'date',
            'tanggal_surat' => 'date',
            'tanggal_masuk' => 'date',
            'bulan_masuk' => 'integer',
            'tahun_masuk' => 'integer',
            'file_size' => 'integer',
        ];
    }

    public static function archiveDateColumn(): string
    {
        return 'tanggal_masuk';
    }

    public static function archiveMonthColumn(): string
    {
        return 'bulan_masuk';
    }

    public static function archiveYearColumn(): string
    {
        return 'tahun_masuk';
    }
}
