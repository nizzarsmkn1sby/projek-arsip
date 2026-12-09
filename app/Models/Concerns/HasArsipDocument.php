<?php

namespace App\Models\Concerns;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasArsipDocument
{
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by')->withTrashed();
    }

    public function fileExtension(): string
    {
        return strtolower(pathinfo((string) $this->file_original_name, PATHINFO_EXTENSION));
    }

    public function isPreviewable(): bool
    {
        return in_array($this->fileExtension(), config('arsip.preview_extensions', ['pdf', 'jpg', 'jpeg', 'png']), true);
    }

    public function formattedFileSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }

    /**
     * Escape SQL LIKE wildcards so user-entered '%' or '_' behaves literally.
     */
    public static function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }

    public function scopeApplyFilters(Builder $query, array $filters): Builder
    {
        $dateCol = static::archiveDateColumn();
        $monthCol = static::archiveMonthColumn();
        $yearCol = static::archiveYearColumn();

        if (! empty($filters['q'])) {
            $term = '%' . static::escapeLike(trim((string) $filters['q'])) . '%';
            $query->where(function (Builder $sub) use ($term) {
                $sub->where('nama_file', 'like', $term)
                    ->orWhere('nomor_surat', 'like', $term)
                    ->orWhere('penanggung_jawab', 'like', $term)
                    ->orWhere('keterangan', 'like', $term);
            });
        }

        if (! empty($filters['nama_file'])) {
            $query->where('nama_file', 'like', '%' . static::escapeLike(trim((string) $filters['nama_file'])) . '%');
        }

        if (! empty($filters['nomor_surat'])) {
            $query->where('nomor_surat', 'like', '%' . static::escapeLike(trim((string) $filters['nomor_surat'])) . '%');
        }

        if (! empty($filters['penanggung_jawab'])) {
            $query->where('penanggung_jawab', 'like', '%' . static::escapeLike(trim((string) $filters['penanggung_jawab'])) . '%');
        }

        if (! empty($filters['kategori_id'])) {
            $query->where('kategori_id', (int) $filters['kategori_id']);
        }

        if (! empty($filters['tanggal'])) {
            $query->whereDate($dateCol, $filters['tanggal']);
        }

        if (! empty($filters['bulan'])) {
            $query->where($monthCol, (int) $filters['bulan']);
        }

        if (! empty($filters['tahun'])) {
            $query->where($yearCol, (int) $filters['tahun']);
        }

        return $query;
    }
}
