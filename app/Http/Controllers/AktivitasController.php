<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AktivitasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $modul = trim((string) $request->input('modul', ''));
        $aksi = trim((string) $request->input('aksi', ''));
        $userId = $request->input('user_id');
        $tanggal = $request->input('tanggal');

        $query = Aktivitas::with('user')->latest('created_at')->latest('id');

        if ($q !== '') {
            $term = '%' . addcslashes($q, '\\%_') . '%';
            $query->where('deskripsi', 'like', $term);
        }

        if ($modul !== '') {
            $query->where('modul', $modul);
        }

        if ($aksi !== '') {
            $query->where('aksi', $aksi);
        }

        if (! empty($userId)) {
            $query->where('user_id', (int) $userId);
        }

        if (! empty($tanggal)) {
            $query->whereDate('created_at', $tanggal);
        }

        $activities = $query->paginate(20)->withQueryString();
        $users = User::withTrashed()->orderBy('name')->get(['id', 'name', 'username']);
        $modulOptions = Aktivitas::select('modul')->distinct()->orderBy('modul')->pluck('modul');
        $aksiOptions = Aktivitas::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');

        return view('aktivitas.index', compact(
            'activities',
            'users',
            'modulOptions',
            'aksiOptions',
            'q',
            'modul',
            'aksi',
            'userId',
            'tanggal'
        ));
    }
}
