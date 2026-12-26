<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArsipBerkas extends Model
{
    protected $table = 'arsip_berkas';

    protected $fillable = [
        'kode_berkas',
        'klasifikasi_ddc_id',
        'uploaded_by',
        'judul',
        'penulis',
        'tahun_terbit',
        'ringkasan_isi',
        'nama_file_asli',
        'nama_file_sistem',
        'path_fisik',
        'ekstensi',
        'mime_type',
        'ukuran_bytes',
        'checksum_sha256',
        'status_integritas',
        'terakhir_dicek_at',
        'status_retensi',
        'tanggal_retensi_berakhir',
        'tanggal_dimusnahkan',
        'alasan_musnah',
        'qr_path',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'ukuran_bytes' => 'integer',
            'terakhir_dicek_at' => 'datetime',
            'tanggal_retensi_berakhir' => 'date',
            'tanggal_dimusnahkan' => 'datetime',
        ];
    }

    public function klasifikasiDdc(): BelongsTo
    {
        return $this->belongsTo(KlasifikasiDdc::class, 'klasifikasi_ddc_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'arsip_berkas_id');
    }

    public function getUkuranLabelAttribute(): string
    {
        $bytes = $this->ukuran_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB (' . number_format($bytes) . ' B)';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB (' . number_format($bytes) . ' B)';
        }
        return number_format($bytes) . ' B';
    }
}
