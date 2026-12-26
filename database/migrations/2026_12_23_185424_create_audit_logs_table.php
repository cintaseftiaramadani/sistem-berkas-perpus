<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('arsip_berkas_id')->nullable()->constrained('arsip_berkas')->nullOnDelete();
            $table->string('kode_berkas_snapshot', 25);
            $table->enum('aksi', ['CREATE', 'READ', 'UPDATE', 'DELETE', 'VERIFY', 'RETENSI']);
            $table->text('deskripsi');
            $table->string('ip_address', 45);
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['aksi', 'created_at'], 'idx_audit_aksi_waktu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
