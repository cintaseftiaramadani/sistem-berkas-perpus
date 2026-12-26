<?php

namespace App\Filament\Resources\ArsipBerkasResource\Pages;

use App\Filament\Resources\ArsipBerkasResource;
use App\Models\KlasifikasiDdc;
use App\Services\ArsipService;
use Filament\Resources\Pages\EditRecord;

class EditArsipBerkas extends EditRecord
{
    protected static string $resource = ArsipBerkasResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->record;
        $ddcBaru = KlasifikasiDdc::findOrFail($data['klasifikasi_ddc_id']);
        $tahunBaru = (int) $data['tahun_terbit'];
        $statusLama = $record->status_retensi;

        if (! empty($data['temp_file'])) {
            $tempPath = $data['temp_file'];
            $namaAsli = $data['nama_file_asli'] ?? basename($tempPath);

            ArsipService::hapusFileFisik($record);
            $metaFile = ArsipService::simpanUpload(
                $tempPath,
                $namaAsli,
                $ddcBaru,
                $tahunBaru,
                $data['judul'],
                $record->kode_berkas
            );
            $qrPath = ArsipService::generateQrCode($record->kode_berkas);

            $data = array_merge($data, $metaFile, ['qr_path' => $qrPath]);
        } else {
            $pathBaru = ArsipService::pindahkanJikaPerlu($record, $ddcBaru, $tahunBaru);
            if ($pathBaru) {
                $data['path_fisik'] = $pathBaru;
            }
        }

        unset($data['temp_file']);

        $statusBaru = $data['status_retensi'] ?? $statusLama;
        $aksi = ($statusBaru !== $statusLama) ? 'RETENSI' : 'UPDATE';
        $ket = ($statusBaru !== $statusLama)
            ? "Perubahan status retensi dari '{$statusLama}' ke '{$statusBaru}'."
            : "Pembaruan metadata dokumen '{$data['judul']}'.";

        ArsipService::log($record, $record->kode_berkas, $aksi, $ket);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
