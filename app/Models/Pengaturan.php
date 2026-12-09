<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
        'deskripsi',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('pengaturan')) {
                return $default;
            }

            $all = Cache::remember('pengaturan.all', 300, function () {
                return static::query()->pluck('nilai', 'kunci')->all();
            });

            return array_key_exists($key, $all) ? $all[$key] : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, mixed $value, ?int $userId = null, ?string $deskripsi = null): void
    {
        $attrs = [
            'nilai' => $value === null ? null : (string) $value,
            'updated_by' => $userId,
        ];
        if ($deskripsi !== null) {
            $attrs['deskripsi'] = $deskripsi;
        }

        static::query()->updateOrCreate(['kunci' => $key], $attrs);
        Cache::forget('pengaturan.all');
    }

    public static function clearCache(): void
    {
        Cache::forget('pengaturan.all');
    }
}
