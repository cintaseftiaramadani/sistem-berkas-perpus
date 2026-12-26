<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('klasifikasi_ddc', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            $table->char('kode_ddc', 3)->unique();
            $table->string('nama_kelas', 100);
            $table->unsignedTinyInteger('default_retensi_tahun')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klasifikasi_ddc');
    }
};
