<?php

namespace App\Services;

use App\Models\Aktivitas;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(
        string $aksi,
        string $modul,
        string $deskripsi,
        ?int $referensiId = null,
        ?int $userId = null
    ): Aktivitas {
        $request = request();

        return Aktivitas::create([
            'user_id' => $userId ?? Auth::id(),
            'aksi' => substr($aksi, 0, 50),
            'modul' => substr($modul, 0, 60),
            'referensi_id' => $referensiId,
            'deskripsi' => $deskripsi,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? substr((string) $request->userAgent(), 0, 490) : null,
            'created_at' => now(),
        ]);
    }
}
