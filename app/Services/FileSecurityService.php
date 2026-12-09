<?php

namespace App\Services;

use App\Models\Pengaturan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class FileSecurityService
{
    public function disk(): string
    {
        return (string) config('arsip.storage_disk', 'local');
    }

    public function maxUploadKilobytes(): int
    {
        $mb = (int) Pengaturan::getValue('maksimal_upload_mb', 0);
        if ($mb >= 1 && $mb <= 100) {
            return $mb * 1024;
        }

        return (int) config('arsip.max_upload_kb', 10240);
    }

    /**
     * Validate file extension, server-side MIME type, and binary magic bytes,
     * then store under private storage with a randomized UUID filename.
     *
     * @return array{path:string,original_name:string,mime:string,size:int,hash:string}
     */
    public function storeSecurely(UploadedFile $file, string $subFolder, string $periodeDate): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $allowedMap = config('arsip.allowed_extensions', []);

        if (! array_key_exists($ext, $allowedMap)) {
            throw ValidationException::withMessages([
                'dokumen' => 'Format file tidak diizinkan. Gunakan PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG.',
            ]);
        }

        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw ValidationException::withMessages([
                'dokumen' => 'File unggahan tidak valid atau gagal dibaca.',
            ]);
        }

        $detectedMime = $this->detectMime($realPath, $file);
        if (! in_array($detectedMime, $allowedMap[$ext], true)) {
            throw ValidationException::withMessages([
                'dokumen' => 'Isi file tidak cocok dengan ekstensi .' . strtoupper($ext) . ' (terdeteksi: ' . $detectedMime . ').',
            ]);
        }

        $this->assertValidSignature($realPath, $ext);

        $year = date('Y', strtotime($periodeDate) ?: time());
        $month = date('m', strtotime($periodeDate) ?: time());
        $directory = 'arsip/' . trim($subFolder, '/') . '/' . $year . '/' . $month;

        $safeOriginal = $this->sanitizeOriginalFilename($file->getClientOriginalName(), $ext);
        $storedName = Str::uuid()->toString() . '.' . $ext;
        $storedPath = $file->storeAs($directory, $storedName, $this->disk());

        if (! $storedPath) {
            throw ValidationException::withMessages([
                'dokumen' => 'Gagal menyimpan dokumen ke penyimpanan server.',
            ]);
        }

        $canonicalMime = $this->canonicalMime($ext, $detectedMime);

        return [
            'path' => $storedPath,
            'original_name' => $safeOriginal,
            'mime' => $canonicalMime,
            'size' => (int) $file->getSize(),
            'hash' => hash_file('sha256', $realPath) ?: '',
        ];
    }

    public function downloadResponse(string $path, string $originalName, string $mime): StreamedResponse
    {
        $this->assertSafePath($path);
        $disk = Storage::disk($this->disk());

        abort_unless($disk->exists($path), 404, 'Dokumen tidak ditemukan di penyimpanan.');

        $safeName = $this->sanitizeHeaderFilename($originalName);

        return $disk->download($path, $safeName, [
            'Content-Type' => $mime ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function previewResponse(string $path, string $originalName, string $mime): StreamedResponse
    {
        $this->assertSafePath($path);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (! in_array($ext, config('arsip.preview_extensions', ['pdf', 'jpg', 'jpeg', 'png']), true)) {
            return $this->downloadResponse($path, $originalName, $mime);
        }

        $disk = Storage::disk($this->disk());
        abort_unless($disk->exists($path), 404, 'Dokumen tidak ditemukan di penyimpanan.');

        $safeName = $this->sanitizeHeaderFilename($originalName);

        return response()->stream(function () use ($disk, $path) {
            $stream = $disk->readStream($path);
            if ($stream !== false) {
                fpassthru($stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, 200, [
            'Content-Type' => $mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; object-src 'self'; style-src 'unsafe-inline';",
        ]);
    }

    public function deleteIfExists(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            $this->assertSafePath($path);
            $disk = Storage::disk($this->disk());
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        } catch (\Throwable) {
            // Never crash hard cleanup if a missing path is encountered.
        }
    }

    private function detectMime(string $realPath, UploadedFile $file): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = finfo_file($finfo, $realPath);
                finfo_close($finfo);
                if (is_string($mime) && $mime !== '') {
                    return strtolower($mime);
                }
            }
        }

        return strtolower((string) $file->getMimeType());
    }

    private function assertValidSignature(string $realPath, string $ext): void
    {
        $handle = fopen($realPath, 'rb');
        if (! $handle) {
            throw ValidationException::withMessages(['dokumen' => 'Tidak dapat membaca berkas dokumen.']);
        }
        $header = fread($handle, 16) ?: '';
        fclose($handle);

        if ($ext === 'pdf') {
            if (! str_starts_with($header, '%PDF-')) {
                throw ValidationException::withMessages([
                    'dokumen' => 'Signature berkas PDF tidak valid (%PDF- tidak ditemukan).',
                ]);
            }
            return;
        }

        if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            $info = @getimagesize($realPath);
            $expectedType = $ext === 'png' ? IMAGETYPE_PNG : IMAGETYPE_JPEG;
            if (! is_array($info) || ($info[2] ?? null) !== $expectedType) {
                throw ValidationException::withMessages([
                    'dokumen' => 'Berkas gambar rusak atau tidak sesuai dengan tipe ' . strtoupper($ext) . '.',
                ]);
            }
            return;
        }

        if (in_array($ext, ['docx', 'xlsx'], true)) {
            if (! str_starts_with($header, "PK\x03\x04") && ! str_starts_with($header, "PK\x05\x06")) {
                throw ValidationException::withMessages([
                    'dokumen' => 'Berkas Office OpenXML (.' . $ext . ') tidak valid.',
                ]);
            }
            if (class_exists(ZipArchive::class)) {
                $zip = new ZipArchive();
                if ($zip->open($realPath) !== true) {
                    throw ValidationException::withMessages([
                        'dokumen' => 'Arsip dokumen .' . $ext . ' rusak atau tidak dapat diverifikasi.',
                    ]);
                }
                $hasContentTypes = $zip->locateName('[Content_Types].xml') !== false;
                $zip->close();
                if (! $hasContentTypes) {
                    throw ValidationException::withMessages([
                        'dokumen' => 'Struktur dokumen .' . $ext . ' tidak valid.',
                    ]);
                }
            }
            return;
        }

        if (in_array($ext, ['doc', 'xls'], true)) {
            $oleHeader = "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1";
            if (! str_starts_with($header, $oleHeader)) {
                throw ValidationException::withMessages([
                    'dokumen' => 'Signature berkas Microsoft Office (.' . $ext . ') tidak valid.',
                ]);
            }
        }
    }

    private function canonicalMime(string $ext, string $detected): string
    {
        return match ($ext) {
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => $detected,
        };
    }

    private function sanitizeOriginalFilename(string $name, string $ext): string
    {
        $base = pathinfo(basename($name), PATHINFO_FILENAME);
        $clean = preg_replace('/[^A-Za-z0-9._\- ]+/', '_', $base) ?: 'dokumen';
        $clean = trim(preg_replace('/\.+/', '.', $clean), ' ._');
        if ($clean === '') {
            $clean = 'dokumen';
        }

        return Str::limit($clean, 180, '') . '.' . $ext;
    }

    private function sanitizeHeaderFilename(string $name): string
    {
        $clean = str_replace(['"', '\\', '/', "\r", "\n"], '_', basename($name));

        return $clean !== '' ? $clean : 'dokumen';
    }

    private function assertSafePath(string $path): void
    {
        $normalized = str_replace('\\', '/', $path);
        abort_if(
            str_contains($normalized, '..') || ! str_starts_with($normalized, 'arsip/'),
            403,
            'Akses path dokumen ditolak.'
        );
    }
}
