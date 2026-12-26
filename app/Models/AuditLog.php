<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'arsip_berkas_id',
        'kode_berkas_snapshot',
        'aksi',
        'deskripsi',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function arsipBerkas(): BelongsTo
    {
        return $this->belongsTo(ArsipBerkas::class, 'arsip_berkas_id');
    }
}
