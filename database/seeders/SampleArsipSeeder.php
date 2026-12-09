<?php

namespace Database\Seeders;

use App\Models\Aktivitas;
use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SampleArsipSeeder extends Seeder
{
    public function run(): void
    {
        if (SuratMasuk::withTrashed()->exists() || SuratKeluar::withTrashed()->exists()) {
            return;
        }

        $admin = User::where('username', 'admin')->first();
        $operator = User::where('username', 'operator')->first();
        $kategoris = Kategori::pluck('id', 'kode');

        if (! $admin || $kategoris->isEmpty()) {
            return;
        }

        $disk = config('arsip.storage_disk', 'local');

        $masukSamples = [
            [
                'nama_file' => 'Undangan Rapat Koordinasi Digitalisasi Arsip Q4',
                'nomor_surat' => '005/UND-DISKOMINFO/X/2026',
                'tmt' => '2026-10-12',
                'tanggal_surat' => '2026-10-05',
                'tanggal_masuk' => '2026-10-06',
                'penanggung_jawab' => 'Budi Santoso, S.Kom',
                'kode' => 'UND',
                'keterangan' => 'Undangan koordinasi integrasi sistem tata naskah elektronik.',
                'user_id' => $admin->id,
            ],
            [
                'nama_file' => 'Surat Keputusan Tim Pengelola Kearsipan 2026',
                'nomor_surat' => '800/SK-SEKDA/XI/2026',
                'tmt' => '2026-11-01',
                'tanggal_surat' => '2026-10-28',
                'tanggal_masuk' => '2026-11-02',
                'penanggung_jawab' => 'Dr. Ratna Dewi',
                'kode' => 'SK',
                'keterangan' => 'Penetapan susunan tim arsiparis dan pengawas dokumen.',
                'user_id' => $admin->id,
            ],
            [
                'nama_file' => 'Permohonan Verifikasi Dokumen Layanan Publik',
                'nomor_surat' => '421/PM-TU/XII/2026',
                'tmt' => '2026-12-03',
                'tanggal_surat' => '2026-12-01',
                'tanggal_masuk' => '2026-12-02',
                'penanggung_jawab' => 'Siti Aminah, S.AP',
                'kode' => 'PM',
                'keterangan' => 'Permintaan validasi berkas arsip kepegawaian dan surat masuk.',
                'user_id' => $operator?->id ?? $admin->id,
            ],
        ];

        foreach ($masukSamples as $item) {
            $date = \Carbon\Carbon::parse($item['tanggal_masuk']);
            $file = $this->createSamplePdf($disk, 'arsip/surat-masuk/' . $date->format('Y/m'), $item['nama_file'], $item['nomor_surat']);

            $record = SuratMasuk::create([
                'nama_file' => $item['nama_file'],
                'nomor_surat' => $item['nomor_surat'],
                'tmt' => $item['tmt'],
                'tanggal_surat' => $item['tanggal_surat'],
                'tanggal_masuk' => $item['tanggal_masuk'],
                'bulan_masuk' => (int) $date->format('n'),
                'tahun_masuk' => (int) $date->format('Y'),
                'penanggung_jawab' => $item['penanggung_jawab'],
                'kategori_id' => $kategoris[$item['kode']] ?? $kategoris->first(),
                'keterangan' => $item['keterangan'],
                'file_path' => $file['path'],
                'file_original_name' => $file['original_name'],
                'file_mime' => 'application/pdf',
                'file_size' => $file['size'],
                'file_hash' => $file['hash'],
                'created_by' => $item['user_id'],
            ]);

            Aktivitas::create([
                'user_id' => $item['user_id'],
                'aksi' => 'create',
                'modul' => 'surat_masuk',
                'referensi_id' => $record->id,
                'deskripsi' => 'Menambahkan surat masuk "' . $record->nama_file . '" (' . $record->nomor_surat . ')',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System Seeder',
                'created_at' => $date->copy()->setTime(9, 15),
            ]);
        }

        $keluarSamples = [
            [
                'nama_file' => 'Surat Tugas Pendampingan Audit Kearsipan',
                'nomor_surat' => '094/ST-ARSIP/X/2026',
                'tmt' => '2026-10-15',
                'tanggal_surat' => '2026-10-14',
                'tanggal_keluar' => '2026-10-14',
                'penanggung_jawab' => 'Ahmad Fauzi, M.Si',
                'kode' => 'ST',
                'keterangan' => 'Penugasan staf tata usaha untuk audit arsip triwulan IV.',
                'user_id' => $admin->id,
            ],
            [
                'nama_file' => 'Pemberitahuan Jadwal Pemeliharaan Server Arsip',
                'nomor_surat' => '028/PB-TI/XI/2026',
                'tmt' => '2026-11-10',
                'tanggal_surat' => '2026-11-08',
                'tanggal_keluar' => '2026-11-09',
                'penanggung_jawab' => 'Budi Santoso, S.Kom',
                'kode' => 'PB',
                'keterangan' => 'Pemberitahuan pembaruan keamanan dan pencadangan basis data berkala.',
                'user_id' => $operator?->id ?? $admin->id,
            ],
            [
                'nama_file' => 'Surat Dinas Pengiriman Rekapitulasi Tahunan',
                'nomor_surat' => '112/SD-TU/XII/2026',
                'tmt' => '2026-12-08',
                'tanggal_surat' => '2026-12-07',
                'tanggal_keluar' => '2026-12-08',
                'penanggung_jawab' => 'Siti Aminah, S.AP',
                'kode' => 'SD',
                'keterangan' => 'Pengiriman laporan arsip surat masuk dan keluar tahun 2026.',
                'user_id' => $operator?->id ?? $admin->id,
            ],
        ];

        foreach ($keluarSamples as $item) {
            $date = \Carbon\Carbon::parse($item['tanggal_keluar']);
            $file = $this->createSamplePdf($disk, 'arsip/surat-keluar/' . $date->format('Y/m'), $item['nama_file'], $item['nomor_surat']);

            $record = SuratKeluar::create([
                'nama_file' => $item['nama_file'],
                'nomor_surat' => $item['nomor_surat'],
                'tmt' => $item['tmt'],
                'tanggal_surat' => $item['tanggal_surat'],
                'tanggal_keluar' => $item['tanggal_keluar'],
                'bulan_keluar' => (int) $date->format('n'),
                'tahun_keluar' => (int) $date->format('Y'),
                'penanggung_jawab' => $item['penanggung_jawab'],
                'kategori_id' => $kategoris[$item['kode']] ?? $kategoris->first(),
                'keterangan' => $item['keterangan'],
                'file_path' => $file['path'],
                'file_original_name' => $file['original_name'],
                'file_mime' => 'application/pdf',
                'file_size' => $file['size'],
                'file_hash' => $file['hash'],
                'created_by' => $item['user_id'],
            ]);

            Aktivitas::create([
                'user_id' => $item['user_id'],
                'aksi' => 'create',
                'modul' => 'surat_keluar',
                'referensi_id' => $record->id,
                'deskripsi' => 'Menambahkan surat keluar "' . $record->nama_file . '" (' . $record->nomor_surat . ')',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System Seeder',
                'created_at' => $date->copy()->setTime(10, 30),
            ]);
        }
    }

    /**
     * Generate a minimal valid PDF document in private storage so preview & download work immediately.
     */
    private function createSamplePdf(string $disk, string $directory, string $title, string $nomor): array
    {
        $safeText = preg_replace('/[^A-Za-z0-9 \-.,\/]/', '', $title . ' - ' . $nomor);
        $stream = "BT\n/F1 14 Tf\n50 750 Td\n(ARSIP DIGITAL RESMI) Tj\n0 -24 Td\n/F1 11 Tf\n(" . $safeText . ") Tj\nET";
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefPos . "\n%%EOF\n";

        $path = $directory . '/' . Str::uuid() . '.pdf';
        Storage::disk($disk)->put($path, $pdf);

        return [
            'path' => $path,
            'original_name' => Str::slug($title) . '.pdf',
            'size' => strlen($pdf),
            'hash' => hash('sha256', $pdf),
        ];
    }
}
