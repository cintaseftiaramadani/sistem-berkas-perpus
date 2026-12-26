<?php

namespace App\Services;

use App\Models\ArsipBerkas;
use App\Models\AuditLog;
use App\Models\KlasifikasiDdc;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ArsipService
{
    public static function generateKodeBerkas(string $kodeDdc, int $tahun): string
    {
        $prefix = "ARC-{$kodeDdc}-{$tahun}-";
        $lastKode = ArsipBerkas::where('kode_berkas', 'like', "{$prefix}%")
            ->orderByDesc('kode_berkas')
            ->value('kode_berkas');

        $nextNumber = $lastKode ? ((int) substr($lastKode, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public static function simpanUpload(
        string $tempPath,
        string $namaFileAsli,
        KlasifikasiDdc $ddc,
        int $tahun,
        string $judul,
        string $kodeBerkas
    ): array {
        $fullTempPath = Storage::disk('local')->path($tempPath);

        $ukuranBytes = filesize($fullTempPath);
        $checksum = hash_file('sha256', $fullTempPath);
        $mimeType = mime_content_type($fullTempPath) ?: 'application/octet-stream';
        $ekstensi = strtolower(pathinfo($namaFileAsli, PATHINFO_EXTENSION)) ?: 'bin';

        $slugJudul = Str::slug(Str::limit($judul, 40, ''));
        $namaFileSistem = "{$kodeBerkas}_{$slugJudul}.{$ekstensi}";
        $folderTujuan = "arsip/{$ddc->kode_ddc}/{$tahun}";

        $pathFisik = Storage::disk('public')->putFileAs(
            $folderTujuan,
            new File($fullTempPath),
            $namaFileSistem
        );

        Storage::disk('local')->delete($tempPath);

        return [
            'nama_file_asli' => $namaFileAsli,
            'nama_file_sistem' => $namaFileSistem,
            'path_fisik' => $pathFisik,
            'ekstensi' => $ekstensi,
            'mime_type' => $mimeType,
            'ukuran_bytes' => $ukuranBytes,
            'checksum_sha256' => $checksum,
            'status_integritas' => 'valid',
            'terakhir_dicek_at' => now(),
        ];
    }

    public static function generateQrCode(string $kodeBerkas): string
    {
        $urlVerifikasi = url("/verifikasi/{$kodeBerkas}");
        $qrPath = "qrcodes/{$kodeBerkas}.svg";

        // Format SVG aman di XAMPP Windows (tidak butuh ekstensi imagick)
        $svg = QrCode::format('svg')->size(300)->margin(2)->generate($urlVerifikasi);
        Storage::disk('public')->put($qrPath, $svg);

        return $qrPath;
    }

    public static function verifikasiIntegritas(ArsipBerkas $arsip): array
    {
        $disk = $arsip->status_retensi === 'musnah' ? 'local' : 'public';

        if (! Storage::disk($disk)->exists($arsip->path_fisik)) {
            $arsip->update([
                'status_integritas' => 'corrupt',
                'terakhir_dicek_at' => now(),
            ]);

            self::log($arsip, $arsip->kode_berkas, 'VERIFY', "File fisik tidak ditemukan di disk {$disk}: {$arsip->path_fisik}");

            return [
                'valid' => false,
                'pesan' => 'File fisik hilang dari penyimpanan!',
            ];
        }

        $fullPath = Storage::disk($disk)->path($arsip->path_fisik);
        $hashAktual = hash_file('sha256', $fullPath);
        $valid = hash_equals($arsip->checksum_sha256, $hashAktual);

        $arsip->update([
            'status_integritas' => $valid ? 'valid' : 'corrupt',
            'terakhir_dicek_at' => now(),
        ]);

        self::log(
            $arsip,
            $arsip->kode_berkas,
            'VERIFY',
            $valid
                ? "Verifikasi SHA-256 VALID ({$hashAktual})."
                : "MISMATCH! DB: {$arsip->checksum_sha256} | Aktual: {$hashAktual}"
        );

        return [
            'valid' => $valid,
            'pesan' => $valid
                ? 'Integritas Valid — sidik jari SHA-256 cocok.'
                : 'CORRUPT — file fisik telah berubah atau rusak!',
        ];
    }

    public static function pindahkanJikaPerlu(ArsipBerkas $arsip, KlasifikasiDdc $ddcBaru, int $tahunBaru): ?string
    {
        if ($arsip->status_retensi === 'musnah') {
            return null;
        }

        $pathBaru = "arsip/{$ddcBaru->kode_ddc}/{$tahunBaru}/{$arsip->nama_file_sistem}";

        if ($pathBaru === $arsip->path_fisik) {
            return null;
        }

        if (Storage::disk('public')->exists($arsip->path_fisik)) {
            Storage::disk('public')->move($arsip->path_fisik, $pathBaru);
            return $pathBaru;
        }

        return null;
    }

    public static function musnahkan(ArsipBerkas $arsip, string $alasan): void
    {
        if ($arsip->status_retensi === 'musnah') {
            return;
        }

        $pathTujuan = "musnah/{$arsip->tahun_terbit}/{$arsip->nama_file_sistem}";

        if (Storage::disk('public')->exists($arsip->path_fisik)) {
            $oldFullPath = Storage::disk('public')->path($arsip->path_fisik);
            Storage::disk('local')->putFileAs(
                "musnah/{$arsip->tahun_terbit}",
                new File($oldFullPath),
                $arsip->nama_file_sistem
            );
            Storage::disk('public')->delete($arsip->path_fisik);
        }

        $arsip->update([
            'path_fisik' => $pathTujuan,
            'status_retensi' => 'musnah',
            'tanggal_dimusnahkan' => now(),
            'alasan_musnah' => $alasan,
        ]);

        self::log(
            $arsip,
            $arsip->kode_berkas,
            'RETENSI',
            "Berkas dimusnahkan & dipindah ke zona privat (storage/app/private/{$pathTujuan}). Alasan: {$alasan}"
        );
    }

    public static function hapusFileFisik(ArsipBerkas $arsip): void
    {
        $disk = $arsip->status_retensi === 'musnah' ? 'local' : 'public';

        if (Storage::disk($disk)->exists($arsip->path_fisik)) {
            Storage::disk($disk)->delete($arsip->path_fisik);
        }

        if ($arsip->qr_path && Storage::disk('public')->exists($arsip->qr_path)) {
            Storage::disk('public')->delete($arsip->qr_path);
        }
    }

    public static function log(?ArsipBerkas $arsip, string $kodeSnapshot, string $aksi, string $deskripsi): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'arsip_berkas_id' => $arsip?->id,
            'kode_berkas_snapshot' => $kodeSnapshot,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'ip_address' => request()?->ip() ?? '127.0.0.1',
            'user_agent' => substr((string) request()?->userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }
}
