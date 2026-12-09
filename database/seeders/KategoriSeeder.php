<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('username', 'admin')->value('id');

        $defaults = [
            [
                'nama_kategori' => 'Surat Undangan',
                'kode' => 'UND',
                'warna' => 'primary',
                'deskripsi' => 'Undangan rapat, acara resmi, seminar, dan kegiatan kedinasan.',
            ],
            [
                'nama_kategori' => 'Surat Keputusan',
                'kode' => 'SK',
                'warna' => 'danger',
                'deskripsi' => 'Keputusan pimpinan, penetapan tim kerja, dan kebijakan resmi.',
            ],
            [
                'nama_kategori' => 'Surat Pemberitahuan',
                'kode' => 'PB',
                'warna' => 'info',
                'deskripsi' => 'Pemberitahuan edaran internal maupun eksternal instansi.',
            ],
            [
                'nama_kategori' => 'Surat Permohonan',
                'kode' => 'PM',
                'warna' => 'warning',
                'deskripsi' => 'Permohonan izin, bantuan, data, atau kerja sama antar unit.',
            ],
            [
                'nama_kategori' => 'Surat Tugas',
                'kode' => 'ST',
                'warna' => 'success',
                'deskripsi' => 'Penugasan perjalanan dinas dan mandat pelaksanaan kegiatan.',
            ],
            [
                'nama_kategori' => 'Surat Dinas',
                'kode' => 'SD',
                'warna' => 'dark',
                'deskripsi' => 'Korespondensi dinas resmi antar bagian atau antar instansi.',
            ],
            [
                'nama_kategori' => 'Lain-lain',
                'kode' => 'LL',
                'warna' => 'secondary',
                'deskripsi' => 'Dokumen surat pendukung lainnya di luar kategori utama.',
            ],
        ];

        foreach ($defaults as $item) {
            Kategori::updateOrCreate(
                ['slug' => Str::slug($item['nama_kategori'])],
                [
                    'nama_kategori' => $item['nama_kategori'],
                    'kode' => $item['kode'],
                    'warna' => $item['warna'],
                    'deskripsi' => $item['deskripsi'],
                    'is_active' => true,
                    'created_by' => $adminId,
                ]
            );
        }
    }
}
