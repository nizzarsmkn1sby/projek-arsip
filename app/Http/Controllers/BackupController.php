<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\ActivityLogger;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct(
        private readonly DatabaseBackupService $backupService
    ) {}

    public function index(): View
    {
        $backups = Backup::with('creator')->latest('id')->paginate(12);

        return view('backups.index', compact('backups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $backup = $this->backupService->createBackup(
            Auth::id(),
            isset($validated['keterangan']) ? trim($validated['keterangan']) : null
        );

        ActivityLogger::log(
            'backup',
            'backup',
            'Membuat backup database "' . $backup->nama_file . '" (' . $backup->formattedFileSize() . ').',
            $backup->id
        );

        return back()->with('success', 'Backup database "' . $backup->nama_file . '" berhasil dibuat dan disimpan secara aman.');
    }

    public function download(Backup $backup): StreamedResponse
    {
        $this->backupService->assertSafeBackupPath($backup->file_path);
        $disk = Storage::disk((string) config('arsip.storage_disk', 'local'));

        abort_unless($disk->exists($backup->file_path), 404, 'File backup tidak ditemukan.');

        ActivityLogger::log(
            'download',
            'backup',
            'Mengunduh file backup "' . $backup->nama_file . '".',
            $backup->id
        );

        return $disk->download($backup->file_path, basename($backup->nama_file), [
            'Content-Type' => 'application/sql',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function destroy(Backup $backup): RedirectResponse
    {
        $this->backupService->assertSafeBackupPath($backup->file_path);
        $disk = Storage::disk((string) config('arsip.storage_disk', 'local'));

        if ($disk->exists($backup->file_path)) {
            $disk->delete($backup->file_path);
        }

        $name = $backup->nama_file;
        $id = $backup->id;
        $backup->delete();

        ActivityLogger::log(
            'delete',
            'backup',
            'Menghapus file backup "' . $name . '".',
            $id
        );

        return back()->with('success', 'File backup "' . $name . '" berhasil dihapus.');
    }
}
