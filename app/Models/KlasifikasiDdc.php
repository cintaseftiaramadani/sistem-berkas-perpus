<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KlasifikasiDdc extends Model
{
    protected $table = 'klasifikasi_ddc';

    protected $fillable = [
        'kode_ddc',
        'nama_kelas',
        'default_retensi_tahun',
    ];

    public function arsipBerkas(): HasMany
    {
        return $this->hasMany(ArsipBerkas::class, 'klasifikasi_ddc_id');
    }
}
