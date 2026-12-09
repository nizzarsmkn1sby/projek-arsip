<?php

namespace App\Http\Controllers;

use App\Models\Concerns\HasArsipDocument;
use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Services\FileSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ArsipController extends Controller
{
    public function __construct(
        private readonly FileSecurityService $fileSecurity
    ) {}

    public function entry(Request $request): View
    {
        $jenis = $request->input('jenis') === 'keluar' ? 'keluar' : 'masuk';
        $kategoris = Kategori::where('is_active', true)->orderBy('nama_kategori')->get();

        return view('arsip.entry', [
            'jenis' => $jenis,
            'kategoris' => $kategoris,
            'maxUploadMb' => (int) ceil($this->fileSecurity->maxUploadKilobytes() / 1024),
        ]);
    }

    public function index(Request $request): View
    {
        $jenis = in_array($request->input('jenis'), ['masuk', 'keluar'], true)
            ? $request->input('jenis')
            : 'semua';
        $status = $request->input('status') === 'terhapus' ? 'terhapus' : 'aktif';

        $filters = $request->only([
            'q',
            'nama_file',
            'nomor_surat',
            'penanggung_jawab',
            'kategori_id',
            'tanggal',
            'bulan',
            'tahun',
        ]);

        $masukQuery = $this->buildSubQuery('surat_masuk', 'masuk', 'tanggal_masuk', 'bulan_masuk', 'tahun_masuk', $status, $filters);
        $keluarQuery = $this->buildSubQuery('surat_keluar', 'keluar', 'tanggal_keluar', 'bulan_keluar', 'tahun_keluar', $status, $filters);

        if ($jenis === 'masuk') {
            $union = $masukQuery;
        } elseif ($jenis === 'keluar') {
            $union = $keluarQuery;
        } else {
            $union = $masukQuery->unionAll($keluarQuery);
        }

        $items = DB::query()
            ->fromSub($union, 'arsip_gabungan')
            ->orderByDesc($status === 'terhapus' ? 'deleted_at' : 'tanggal_arsip')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $trashMasuk = SuratMasuk::onlyTrashed()->count();
        $trashKeluar = SuratKeluar::onlyTrashed()->count();

        $tahunOptions = collect([now()->year])
            ->merge(SuratMasuk::withTrashed()->select('tahun_masuk')->distinct()->pluck('tahun_masuk'))
            ->merge(SuratKeluar::withTrashed()->select('tahun_keluar')->distinct()->pluck('tahun_keluar'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('arsip.index', [
            'items' => $items,
            'jenis' => $jenis,
            'status' => $status,
            'filters' => $filters,
            'kategoris' => $kategoris,
            'tahunOptions' => $tahunOptions,
            'trashTotal' => $trashMasuk + $trashKeluar,
        ]);
    }

    private function buildSubQuery(
        string $table,
        string $jenis,
        string $dateCol,
        string $monthCol,
        string $yearCol,
        string $status,
        array $filters
    ) {
        $q = DB::table($table . ' as s')
            ->leftJoin('kategori as k', 'k.id', '=', 's.kategori_id')
            ->leftJoin('users as u', 'u.id', '=', 's.created_by')
            ->select([
                's.id',
                DB::raw("'{$jenis}' as jenis"),
                's.nama_file',
                's.nomor_surat',
                's.tmt',
                's.tanggal_surat',
                DB::raw("s.{$dateCol} as tanggal_arsip"),
                DB::raw("s.{$monthCol} as bulan_arsip"),
                DB::raw("s.{$yearCol} as tahun_arsip"),
                's.penanggung_jawab',
                's.kategori_id',
                'k.nama_kategori',
                'k.warna as kategori_warna',
                's.file_original_name',
                's.file_size',
                'u.name as creator_name',
                's.deleted_at',
                's.created_at',
            ]);

        if ($status === 'terhapus') {
            $q->whereNotNull('s.deleted_at');
        } else {
            $q->whereNull('s.deleted_at');
        }

        if (! empty($filters['q'])) {
            $term = '%' . HasArsipDocument::escapeLike(trim((string) $filters['q'])) . '%';
            $q->where(function ($sub) use ($term) {
                $sub->where('s.nama_file', 'like', $term)
                    ->orWhere('s.nomor_surat', 'like', $term)
                    ->orWhere('s.penanggung_jawab', 'like', $term)
                    ->orWhere('s.keterangan', 'like', $term);
            });
        }

        if (! empty($filters['nama_file'])) {
            $q->where('s.nama_file', 'like', '%' . HasArsipDocument::escapeLike(trim((string) $filters['nama_file'])) . '%');
        }

        if (! empty($filters['nomor_surat'])) {
            $q->where('s.nomor_surat', 'like', '%' . HasArsipDocument::escapeLike(trim((string) $filters['nomor_surat'])) . '%');
        }

        if (! empty($filters['penanggung_jawab'])) {
            $q->where('s.penanggung_jawab', 'like', '%' . HasArsipDocument::escapeLike(trim((string) $filters['penanggung_jawab'])) . '%');
        }

        if (! empty($filters['kategori_id'])) {
            $q->where('s.kategori_id', (int) $filters['kategori_id']);
        }

        if (! empty($filters['tanggal'])) {
            $q->whereDate('s.' . $dateCol, $filters['tanggal']);
        }

        if (! empty($filters['bulan'])) {
            $q->where('s.' . $monthCol, (int) $filters['bulan']);
        }

        if (! empty($filters['tahun'])) {
            $q->where('s.' . $yearCol, (int) $filters['tahun']);
        }

        return $q;
    }
}
