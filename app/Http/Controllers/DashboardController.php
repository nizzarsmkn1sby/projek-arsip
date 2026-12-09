<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $selectedYear = (int) $request->input('tahun', now()->year);

        $totalSuratMasuk = SuratMasuk::count();
        $totalSuratKeluar = SuratKeluar::count();
        $totalDokumen = $totalSuratMasuk + $totalSuratKeluar;
        $totalTrash = SuratMasuk::onlyTrashed()->count() + SuratKeluar::onlyTrashed()->count();
        $totalKategori = Kategori::where('is_active', true)->count();

        $pendingUsersCount = Auth::user()?->isAdmin()
            ? User::where('status', User::STATUS_PENDING)->count()
            : 0;

        $masukByMonth = SuratMasuk::query()
            ->selectRaw('bulan_masuk as bulan, COUNT(*) as total')
            ->where('tahun_masuk', $selectedYear)
            ->groupBy('bulan_masuk')
            ->pluck('total', 'bulan');

        $keluarByMonth = SuratKeluar::query()
            ->selectRaw('bulan_keluar as bulan, COUNT(*) as total')
            ->where('tahun_keluar', $selectedYear)
            ->groupBy('bulan_keluar')
            ->pluck('total', 'bulan');

        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyMasukData = [];
        $monthlyKeluarData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyMasukData[] = (int) ($masukByMonth[$m] ?? 0);
            $monthlyKeluarData[] = (int) ($keluarByMonth[$m] ?? 0);
        }

        $kategoris = Kategori::query()
            ->withCount(['suratMasuk', 'suratKeluar'])
            ->orderBy('nama_kategori')
            ->get()
            ->map(function (Kategori $kat) {
                $kat->total_dokumen = $kat->surat_masuk_count + $kat->surat_keluar_count;
                return $kat;
            });

        $categoryChart = [
            'labels' => $kategoris->pluck('nama_kategori')->values()->all(),
            'totals' => $kategoris->pluck('total_dokumen')->values()->all(),
            'masuk' => $kategoris->pluck('surat_masuk_count')->values()->all(),
            'keluar' => $kategoris->pluck('surat_keluar_count')->values()->all(),
        ];

        $monthlyChart = [
            'year' => $selectedYear,
            'labels' => $monthLabels,
            'masuk' => $monthlyMasukData,
            'keluar' => $monthlyKeluarData,
        ];

        $tahunOptions = collect([now()->year])
            ->merge(SuratMasuk::select('tahun_masuk')->distinct()->pluck('tahun_masuk'))
            ->merge(SuratKeluar::select('tahun_keluar')->distinct()->pluck('tahun_keluar'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $activityQuery = Aktivitas::with('user')->latest('created_at')->latest('id');
        if (! Auth::user()?->isAdmin()) {
            $activityQuery->whereIn('modul', ['surat_masuk', 'surat_keluar', 'auth'])
                ->where(function ($q) {
                    $q->where('user_id', Auth::id())
                        ->orWhereIn('modul', ['surat_masuk', 'surat_keluar']);
                });
        }
        $recentActivities = $activityQuery->limit(8)->get();

        $recentMasuk = SuratMasuk::with('kategori')->latest('tanggal_masuk')->latest('id')->limit(5)->get();
        $recentKeluar = SuratKeluar::with('kategori')->latest('tanggal_keluar')->latest('id')->limit(5)->get();

        return view('dashboard.index', compact(
            'selectedYear',
            'tahunOptions',
            'totalSuratMasuk',
            'totalSuratKeluar',
            'totalDokumen',
            'totalTrash',
            'totalKategori',
            'pendingUsersCount',
            'kategoris',
            'categoryChart',
            'monthlyChart',
            'recentActivities',
            'recentMasuk',
            'recentKeluar'
        ));
    }
}
