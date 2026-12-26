<?php

namespace App\Filament\Widgets;

use App\Models\ArsipBerkas;
use App\Models\AuditLog;
use App\Models\KlasifikasiDdc;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ArsipStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalArsip = ArsipBerkas::count();
        $totalBytes = (int) ArsipBerkas::sum('ukuran_bytes');
        $totalUkuran = $totalBytes >= 1048576
            ? number_format($totalBytes / 1048576, 2) . ' MB'
            : number_format($totalBytes / 1024, 1) . ' KB';

        $aktif = ArsipBerkas::where('status_retensi', 'aktif')->count();
        $inaktif = ArsipBerkas::where('status_retensi', 'inaktif')->count();
        $musnah = ArsipBerkas::where('status_retensi', 'musnah')->count();
        $corrupt = ArsipBerkas::where('status_integritas', 'corrupt')->count();

        return [
            Stat::make('Total Arsip Tersimpan', $totalArsip)
                ->description('Kapasitas fisik: ' . $totalUkuran)
                ->descriptionIcon('heroicon-m-circle-stack')
                ->color('primary'),
            Stat::make('Status Retensi Aktif', $aktif)
                ->description("Inaktif: {$inaktif} | Musnah: {$musnah}")
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),
            Stat::make('Integritas Corrupt', $corrupt)
                ->description($corrupt > 0 ? 'Perlu pemeriksaan SHA-256!' : 'Semua berkas terverifikasi valid')
                ->descriptionIcon($corrupt > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-shield-check')
                ->color($corrupt > 0 ? 'danger' : 'success'),
            Stat::make('Direktori DDC & Log I/O', KlasifikasiDdc::count() . ' Kelas')
                ->description('Total aktivitas tercatat: ' . AuditLog::count())
                ->descriptionIcon('heroicon-m-folder-open')
                ->color('info'),
        ];
    }
}
