<?php

namespace App\Filament\Resources\ArsipBerkasResource\Pages;

use App\Filament\Resources\ArsipBerkasResource;
use App\Models\ArsipBerkas;
use App\Models\KlasifikasiDdc;
use App\Services\ArsipService;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateArsipBerkas extends CreateRecord
{
    protected static string $resource = ArsipBerkasResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $ddc = KlasifikasiDdc::findOrFail($data['klasifikasi_ddc_id']);
        $tahun = (int) $data['tahun_terbit'];
        $kodeBerkas = ArsipService::generateKodeBerkas($ddc->kode_ddc, $tahun);

        $tempPath = $data['temp_file'];
        $namaAsli = $data['nama_file_asli'] ?? basename($tempPath);

        $metaFile = ArsipService::simpanUpload(
            $tempPath,
            $namaAsli,
            $ddc,
            $tahun,
            $data['judul'],
            $kodeBerkas
        );

        $qrPath = ArsipService::generateQrCode($kodeBerkas);

        unset($data['temp_file']);

        $arsip = ArsipBerkas::create(array_merge($data, $metaFile, [
            'kode_berkas' => $kodeBerkas,
            'uploaded_by' => auth()->id(),
            'tanggal_retensi_berakhir' => Carbon::create($tahun + $ddc->default_retensi_tahun, 12, 31)->toDateString(),
            'qr_path' => $qrPath,
        ]));

        ArsipService::log(
            $arsip,
            $arsip->kode_berkas,
            'CREATE',
            "Upload '{$arsip->nama_file_asli}' ({$arsip->ukuran_bytes} B) ke {$arsip->path_fisik} | SHA-256: {$arsip->checksum_sha256}"
        );

        return $arsip;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
