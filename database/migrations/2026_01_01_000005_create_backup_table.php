<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup', function (Blueprint $table) {
            $table->id();
            $table->string('nama_file', 191);
            $table->string('file_path', 500);
            $table->unsignedBigInteger('ukuran_file');
            $table->string('checksum_sha256', 64);
            $table->unsignedInteger('jumlah_tabel')->default(0);
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup');
    }
};
