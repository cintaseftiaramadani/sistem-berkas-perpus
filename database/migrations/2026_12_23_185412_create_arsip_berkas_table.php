<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arsip_berkas', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            $table->string('kode_berkas', 25)->unique();
            $table->foreignId('klasifikasi_ddc_id')->constrained('klasifikasi_ddc')->restrictOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();

            $table->string('judul', 255);
            $table->string('penulis', 150);
            $table->unsignedSmallInteger('tahun_terbit');
            $table->text('ringkasan_isi')->nullable();

            $table->string('nama_file_asli', 255);
            $table->string('nama_file_sistem', 255);
            $table->string('path_fisik', 500);
            $table->string('ekstensi', 10);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran_bytes');
            $table->char('checksum_sha256', 64);
            $table->enum('status_integritas', ['valid', 'corrupt'])->default('valid');
            $table->timestamp('terakhir_dicek_at')->nullable();

            $table->enum('status_retensi', ['aktif', 'inaktif', 'musnah'])->default('aktif');
            $table->date('tanggal_retensi_berakhir')->nullable();
            $table->timestamp('tanggal_dimusnahkan')->nullable();
            $table->text('alasan_musnah')->nullable();
            $table->string('qr_path', 255)->nullable();
            $table->timestamps();

            // B-Tree Indexes
            $table->index('judul', 'idx_arsip_judul');
            $table->index('penulis', 'idx_arsip_penulis');
            $table->index('tahun_terbit', 'idx_arsip_tahun_terbit');
            $table->index(['status_retensi', 'tahun_terbit'], 'idx_arsip_retensi_tahun');

            // Full-Text Index
            $table->fullText(['judul', 'ringkasan_isi'], 'ft_arsip_konten');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_berkas');
    }
};
