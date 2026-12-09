<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Backup extends Model
{
    protected $table = 'backup';

    protected $fillable = [
        'nama_file',
        'file_path',
        'ukuran_file',
        'checksum_sha256',
        'jumlah_tabel',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
            'jumlah_tabel' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function formattedFileSize(): string
    {
        $bytes = (int) $this->ukuran_file;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}
