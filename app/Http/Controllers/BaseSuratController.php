<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Services\ActivityLogger;
use App\Services\FileSecurityService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

abstract class BaseSuratController extends Controller
{
    public function __construct(
        protected readonly FileSecurityService $fileSecurity
    ) {}

    /** @return class-string<Model> */
    abstract protected function modelClass(): string;

    abstract protected function routePrefix(): string;

    abstract protected function moduleKey(): string;

    abstract protected function storageSubFolder(): string;

    abstract protected function pageTitle(): string;

    abstract protected function dateField(): string;

    abstract protected function monthField(): string;

    abstract protected function yearField(): string;

    public function index(Request $request): View
    {
        $model = $this->modelClass();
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

        $query = $model::query()->with(['kategori', 'creator', 'deleter']);
        if ($status === 'terhapus') {
            $query->onlyTrashed()->latest('deleted_at');
        } else {
            $query->latest($this->dateField())->latest('id');
        }

        $items = $query->applyFilters($filters)
            ->paginate(12)
            ->withQueryString();

        $trashCount = $model::onlyTrashed()->count();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $yearCol = $this->yearField();
        $tahunOptions = $model::withTrashed()
            ->select($yearCol)
            ->distinct()
            ->orderByDesc($yearCol)
            ->pluck($yearCol)
            ->filter()
            ->values();
        if (! $tahunOptions->contains((int) now()->year)) {
            $tahunOptions->prepend((int) now()->year);
        }

        return view('surat.index', [
            'items' => $items,
            'status' => $status,
            'filters' => $filters,
            'trashCount' => $trashCount,
            'kategoris' => $kategoris,
            'tahunOptions' => $tahunOptions,
            'meta' => $this->viewMeta(),
        ]);
    }

    public function create(): View
    {
        $kategoris = Kategori::where('is_active', true)->orderBy('nama_kategori')->get();

        return view('surat.form', [
            'item' => null,
            'kategoris' => $kategoris,
            'meta' => $this->viewMeta(),
            'maxUploadMb' => (int) ceil($this->fileSecurity->maxUploadKilobytes() / 1024),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request, isUpdate: false);
        $dateField = $this->dateField();
        $monthField = $this->monthField();
        $yearField = $this->yearField();

        $date = Carbon::parse($validated[$dateField]);
        $storedFile = $this->fileSecurity->storeSecurely(
            $request->file('dokumen'),
            $this->storageSubFolder(),
            $date->toDateString()
        );

        try {
            $record = DB::transaction(function () use ($validated, $date, $dateField, $monthField, $yearField, $storedFile) {
                $model = $this->modelClass();

                return $model::create([
                    'nama_file' => trim($validated['nama_file']),
                    'nomor_surat' => trim($validated['nomor_surat']),
                    'tmt' => $validated['tmt'],
                    'tanggal_surat' => $validated['tanggal_surat'],
                    $dateField => $date->toDateString(),
                    $monthField => (int) ($validated[$monthField] ?? $date->month),
                    $yearField => (int) ($validated[$yearField] ?? $date->year),
                    'penanggung_jawab' => trim($validated['penanggung_jawab']),
                    'kategori_id' => (int) $validated['kategori_id'],
                    'keterangan' => isset($validated['keterangan']) ? trim($validated['keterangan']) : null,
                    'file_path' => $storedFile['path'],
                    'file_original_name' => $storedFile['original_name'],
                    'file_mime' => $storedFile['mime'],
                    'file_size' => $storedFile['size'],
                    'file_hash' => $storedFile['hash'],
                    'created_by' => Auth::id(),
                ]);
            });
        } catch (\Throwable $e) {
            $this->fileSecurity->deleteIfExists($storedFile['path']);
            throw $e;
        }

        ActivityLogger::log(
            'create',
            $this->moduleKey(),
            'Menambahkan ' . strtolower($this->pageTitle()) . ' "' . $record->nama_file . '" (' . $record->nomor_surat . ').',
            $record->id
        );

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with('success', $this->pageTitle() . ' berhasil disimpan ke arsip.');
    }

    public function show(int $id): View
    {
        $model = $this->modelClass();
        $item = $model::withTrashed()
            ->with(['kategori', 'creator', 'updater', 'deleter'])
            ->findOrFail($id);

        return view('surat.show', [
            'item' => $item,
            'meta' => $this->viewMeta(),
        ]);
    }

    public function edit(int $id): View
    {
        $model = $this->modelClass();
        $item = $model::findOrFail($id);

        $kategoris = Kategori::query()
            ->where('is_active', true)
            ->orWhere('id', $item->kategori_id)
            ->orderBy('nama_kategori')
            ->get();

        return view('surat.form', [
            'item' => $item,
            'kategoris' => $kategoris,
            'meta' => $this->viewMeta(),
            'maxUploadMb' => (int) ceil($this->fileSecurity->maxUploadKilobytes() / 1024),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::findOrFail($id);

        $validated = $this->validateRequest($request, isUpdate: true);
        $dateField = $this->dateField();
        $monthField = $this->monthField();
        $yearField = $this->yearField();

        $date = Carbon::parse($validated[$dateField]);
        $newFile = null;
        $oldFilePath = $item->file_path;

        if ($request->hasFile('dokumen')) {
            $newFile = $this->fileSecurity->storeSecurely(
                $request->file('dokumen'),
                $this->storageSubFolder(),
                $date->toDateString()
            );
        }

        try {
            DB::transaction(function () use ($item, $validated, $date, $dateField, $monthField, $yearField, $newFile) {
                $payload = [
                    'nama_file' => trim($validated['nama_file']),
                    'nomor_surat' => trim($validated['nomor_surat']),
                    'tmt' => $validated['tmt'],
                    'tanggal_surat' => $validated['tanggal_surat'],
                    $dateField => $date->toDateString(),
                    $monthField => (int) ($validated[$monthField] ?? $date->month),
                    $yearField => (int) ($validated[$yearField] ?? $date->year),
                    'penanggung_jawab' => trim($validated['penanggung_jawab']),
                    'kategori_id' => (int) $validated['kategori_id'],
                    'keterangan' => isset($validated['keterangan']) ? trim($validated['keterangan']) : null,
                    'updated_by' => Auth::id(),
                ];

                if ($newFile !== null) {
                    $payload['file_path'] = $newFile['path'];
                    $payload['file_original_name'] = $newFile['original_name'];
                    $payload['file_mime'] = $newFile['mime'];
                    $payload['file_size'] = $newFile['size'];
                    $payload['file_hash'] = $newFile['hash'];
                }

                $item->update($payload);
            });
        } catch (\Throwable $e) {
            if ($newFile !== null) {
                $this->fileSecurity->deleteIfExists($newFile['path']);
            }
            throw $e;
        }

        if ($newFile !== null && $oldFilePath !== $newFile['path']) {
            $this->fileSecurity->deleteIfExists($oldFilePath);
        }

        ActivityLogger::log(
            'update',
            $this->moduleKey(),
            'Memperbarui ' . strtolower($this->pageTitle()) . ' "' . $item->nama_file . '" (' . $item->nomor_surat . ').',
            $item->id
        );

        return redirect()
            ->route($this->routePrefix() . '.show', $item->id)
            ->with('success', 'Data ' . strtolower($this->pageTitle()) . ' berhasil diperbarui.');
    }

    public function download(int $id): StreamedResponse
    {
        $model = $this->modelClass();
        $item = $model::withTrashed()->findOrFail($id);

        ActivityLogger::log(
            'download',
            $this->moduleKey(),
            'Mengunduh dokumen "' . $item->file_original_name . '" (' . $item->nomor_surat . ').',
            $item->id
        );

        return $this->fileSecurity->downloadResponse(
            $item->file_path,
            $item->file_original_name,
            $item->file_mime
        );
    }

    public function preview(int $id): StreamedResponse
    {
        $model = $this->modelClass();
        $item = $model::withTrashed()->findOrFail($id);

        ActivityLogger::log(
            'preview',
            $this->moduleKey(),
            'Melihat pratinjau dokumen "' . $item->file_original_name . '" (' . $item->nomor_surat . ').',
            $item->id
        );

        return $this->fileSecurity->previewResponse(
            $item->file_path,
            $item->file_original_name,
            $item->file_mime
        );
    }

    public function destroy(int $id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::findOrFail($id);

        $item->forceFill(['deleted_by' => Auth::id()])->saveQuietly();
        $item->delete();

        ActivityLogger::log(
            'delete',
            $this->moduleKey(),
            'Menghapus sementara (soft delete) ' . strtolower($this->pageTitle()) . ' "' . $item->nama_file . '" (' . $item->nomor_surat . ').',
            $item->id
        );

        return back()->with('success', $this->pageTitle() . ' dipindahkan ke Tempat Sampah Arsip dan masih dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::onlyTrashed()->findOrFail($id);

        $item->restore();
        $item->forceFill(['deleted_by' => null])->saveQuietly();

        ActivityLogger::log(
            'restore',
            $this->moduleKey(),
            'Memulihkan ' . strtolower($this->pageTitle()) . ' "' . $item->nama_file . '" (' . $item->nomor_surat . ').',
            $item->id
        );

        return back()->with('success', $this->pageTitle() . ' berhasil dipulihkan ke daftar arsip aktif.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang diizinkan menghapus arsip secara permanen.');

        $model = $this->modelClass();
        $item = $model::onlyTrashed()->findOrFail($id);
        $filePath = $item->file_path;
        $label = $item->nama_file . ' (' . $item->nomor_surat . ')';

        $item->forceDelete();
        $this->fileSecurity->deleteIfExists($filePath);

        ActivityLogger::log(
            'force_delete',
            $this->moduleKey(),
            'Menghapus permanen ' . strtolower($this->pageTitle()) . ' "' . $label . '".',
            $id
        );

        return back()->with('success', $this->pageTitle() . ' dan berkasnya telah dihapus secara permanen.');
    }

    protected function validateRequest(Request $request, bool $isUpdate): array
    {
        $dateField = $this->dateField();
        $monthField = $this->monthField();
        $yearField = $this->yearField();
        $maxKb = $this->fileSecurity->maxUploadKilobytes();

        return $request->validate([
            'nama_file' => ['required', 'string', 'max:191'],
            'nomor_surat' => ['required', 'string', 'max:150'],
            'tmt' => ['required', 'date'],
            'tanggal_surat' => ['required', 'date'],
            $dateField => ['required', 'date'],
            $monthField => ['nullable', 'integer', 'between:1,12'],
            $yearField => ['nullable', 'integer', 'between:1990,2100'],
            'penanggung_jawab' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'dokumen' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:' . $maxKb,
            ],
        ], [
            'nama_file.required' => 'Nama file atau nama dokumen wajib diisi.',
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'tmt.required' => 'TMT (Terhitung Mulai Tanggal) wajib diisi.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            "{$dateField}.required" => ucfirst(str_replace('_', ' ', $dateField)) . ' wajib diisi.',
            'penanggung_jawab.required' => 'Nama penanggung jawab wajib diisi.',
            'kategori_id.required' => 'Kategori surat wajib dipilih.',
            'dokumen.required' => 'Dokumen surat wajib diunggah.',
            'dokumen.mimes' => 'Format dokumen harus PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG.',
            'dokumen.max' => 'Ukuran dokumen maksimal ' . ceil($maxKb / 1024) . ' MB.',
        ]);
    }

    protected function viewMeta(): array
    {
        return [
            'title' => $this->pageTitle(),
            'route_prefix' => $this->routePrefix(),
            'module_key' => $this->moduleKey(),
            'date_field' => $this->dateField(),
            'month_field' => $this->monthField(),
            'year_field' => $this->yearField(),
            'date_label' => $this->moduleKey() === 'surat_masuk' ? 'Tanggal Masuk' : 'Tanggal Keluar',
            'month_label' => $this->moduleKey() === 'surat_masuk' ? 'Bulan Masuk' : 'Bulan Keluar',
            'year_label' => $this->moduleKey() === 'surat_masuk' ? 'Tahun Masuk' : 'Tahun Keluar',
            'is_masuk' => $this->moduleKey() === 'surat_masuk',
        ];
    }
}
