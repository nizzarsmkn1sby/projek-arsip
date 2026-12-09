<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('nama_file', 191);
            $table->string('nomor_surat', 150)->index();
            $table->date('tmt');
            $table->date('tanggal_surat')->index();
            $table->date('tanggal_keluar')->index();
            $table->unsignedTinyInteger('bulan_keluar')->index();
            $table->unsignedSmallInteger('tahun_keluar')->index();
            $table->string('penanggung_jawab', 150)->index();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->text('keterangan')->nullable();
            $table->string('file_path', 500);
            $table->string('file_original_name', 255);
            $table->string('file_mime', 120);
            $table->unsignedBigInteger('file_size');
            $table->string('file_hash', 64);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tahun_keluar', 'bulan_keluar'], 'idx_surat_keluar_periode');
            $table->index('deleted_at', 'idx_surat_keluar_deleted');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
