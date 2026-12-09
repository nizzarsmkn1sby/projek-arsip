<?php

namespace App\Models;

use App\Models\Concerns\HasArsipDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratKeluar extends Model
{
    use SoftDeletes, HasArsipDocument;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'nama_file',
        'nomor_surat',
        'tmt',
        'tanggal_surat',
        'tanggal_keluar',
        'bulan_keluar',
        'tahun_keluar',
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
            'tanggal_keluar' => 'date',
            'bulan_keluar' => 'integer',
            'tahun_keluar' => 'integer',
            'file_size' => 'integer',
        ];
    }

    public static function archiveDateColumn(): string
    {
        return 'tanggal_keluar';
    }

    public static function archiveMonthColumn(): string
    {
        return 'bulan_keluar';
    }

    public static function archiveYearColumn(): string
    {
        return 'tahun_keluar';
    }
}
