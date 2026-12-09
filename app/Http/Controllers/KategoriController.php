<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    private const ALLOWED_COLORS = ['primary', 'success', 'info', 'warning', 'danger', 'secondary', 'dark'];

    public function index(): View
    {
        $kategoris = Kategori::query()
            ->withCount(['suratMasuk', 'suratKeluar'])
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', [
            'kategoris' => $kategoris,
            'colors' => self::ALLOWED_COLORS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'min:2', 'max:100', 'unique:kategori,nama_kategori'],
            'kode' => ['nullable', 'string', 'max:20', 'alpha_num'],
            'warna' => ['required', Rule::in(self::ALLOWED_COLORS)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        $slugBase = Str::slug($validated['nama_kategori']);
        $slug = $slugBase !== '' ? $slugBase : Str::random(8);
        if (Kategori::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(4));
        }

        $kategori = Kategori::create([
            'nama_kategori' => trim($validated['nama_kategori']),
            'slug' => $slug,
            'kode' => isset($validated['kode']) ? strtoupper(trim($validated['kode'])) : null,
            'warna' => $validated['warna'],
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        ActivityLogger::log(
            'create',
            'kategori',
            'Menambahkan kategori arsip "' . $kategori->nama_kategori . '".',
            $kategori->id
        );

        return back()->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id),
            ],
            'kode' => ['nullable', 'string', 'max:20', 'alpha_num'],
            'warna' => ['required', Rule::in(self::ALLOWED_COLORS)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
            'kode' => isset($validated['kode']) ? strtoupper(trim($validated['kode'])) : null,
            'warna' => $validated['warna'],
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log(
            'update',
            'kategori',
            'Memperbarui kategori arsip "' . $kategori->nama_kategori . '".',
            $kategori->id
        );

        return back()->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $usedMasuk = $kategori->suratMasuk()->withTrashed()->count();
        $usedKeluar = $kategori->suratKeluar()->withTrashed()->count();
        $totalUsed = $usedMasuk + $usedKeluar;

        if ($totalUsed > 0) {
            return back()->withErrors([
                'kategori' => "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih memiliki {$totalUsed} arsip surat (termasuk di tempat sampah). Nonaktifkan kategori jika tidak ingin dipakai lagi.",
            ]);
        }

        $name = $kategori->nama_kategori;
        $id = $kategori->id;
        $kategori->delete();

        ActivityLogger::log(
            'delete',
            'kategori',
            'Menghapus kategori arsip "' . $name . '".',
            $id
        );

        return back()->with('success', 'Kategori "' . $name . '" berhasil dihapus.');
    }
}
