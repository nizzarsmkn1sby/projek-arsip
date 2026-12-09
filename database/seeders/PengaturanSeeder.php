<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'nama_aplikasi' => ['E-Arsip Surat', 'Nama aplikasi yang tampil pada header dan judul halaman'],
            'nama_instansi' => ['Sekretariat Tata Usaha', 'Nama instansi atau unit kerja pemilik arsip'],
            'subjudul_instansi' => ['Sistem Informasi Pengarsipan Surat Masuk & Surat Keluar', 'Deskripsi singkat aplikasi pada halaman masuk dan header'],
            'alamat_instansi' => ['Jl. Merdeka Raya No. 10, Jakarta', 'Alamat instansi untuk identitas sistem'],
            'registrasi_terbuka' => ['1', 'Izinkan halaman pendaftaran pengguna baru (1 = Ya, 0 = Tidak)'],
            'wajib_persetujuan_admin' => ['1', 'Setiap pendaftaran baru wajib disetujui Admin sebelum login'],
            'maksimal_upload_mb' => ['10', 'Batas maksimal ukuran dokumen yang diunggah (MB)'],
        ];

        foreach ($defaults as $kunci => [$nilai, $deskripsi]) {
            Pengaturan::firstOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai, 'deskripsi' => $deskripsi]
            );
        }

        Pengaturan::clearCache();
    }
}
