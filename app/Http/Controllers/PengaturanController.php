<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $settings = [
            'nama_aplikasi' => Pengaturan::getValue('nama_aplikasi', 'E-Arsip Surat'),
            'nama_instansi' => Pengaturan::getValue('nama_instansi', 'Sekretariat Tata Usaha'),
            'subjudul_instansi' => Pengaturan::getValue('subjudul_instansi', 'Sistem Informasi Pengarsipan Surat Masuk & Surat Keluar'),
            'alamat_instansi' => Pengaturan::getValue('alamat_instansi', ''),
            'registrasi_terbuka' => Pengaturan::getValue('registrasi_terbuka', '1'),
            'wajib_persetujuan_admin' => Pengaturan::getValue('wajib_persetujuan_admin', '1'),
            'maksimal_upload_mb' => Pengaturan::getValue('maksimal_upload_mb', '10'),
        ];

        return view('pengaturan.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_aplikasi' => ['required', 'string', 'min:2', 'max:80'],
            'nama_instansi' => ['required', 'string', 'min:2', 'max:120'],
            'subjudul_instansi' => ['nullable', 'string', 'max:200'],
            'alamat_instansi' => ['nullable', 'string', 'max:255'],
            'maksimal_upload_mb' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $userId = Auth::id();
        Pengaturan::setValue('nama_aplikasi', trim($validated['nama_aplikasi']), $userId);
        Pengaturan::setValue('nama_instansi', trim($validated['nama_instansi']), $userId);
        Pengaturan::setValue('subjudul_instansi', trim((string) ($validated['subjudul_instansi'] ?? '')), $userId);
        Pengaturan::setValue('alamat_instansi', trim((string) ($validated['alamat_instansi'] ?? '')), $userId);
        Pengaturan::setValue('maksimal_upload_mb', (string) $validated['maksimal_upload_mb'], $userId);
        Pengaturan::setValue('registrasi_terbuka', $request->boolean('registrasi_terbuka') ? '1' : '0', $userId);
        Pengaturan::setValue('wajib_persetujuan_admin', $request->boolean('wajib_persetujuan_admin') ? '1' : '0', $userId);

        ActivityLogger::log(
            'update_settings',
            'pengaturan',
            'Memperbarui pengaturan sistem dan kebijakan keamanan unggahan/registrasi.'
        );

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
