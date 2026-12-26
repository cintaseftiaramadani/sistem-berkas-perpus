<?php

namespace App\Filament\Widgets;

use App\Models\ArsipBerkas;
use Filament\Widgets\ChartWidget;

class ArsipRetensiChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Status Retensi';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $aktif = ArsipBerkas::where('status_retensi', 'aktif')->count();
        $inaktif = ArsipBerkas::where('status_retensi', 'inaktif')->count();
        $musnah = ArsipBerkas::where('status_retensi', 'musnah')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Berkas',
                    'data' => [$aktif, $inaktif, $musnah],
                    'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['Aktif', 'Inaktif', 'Musnah'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
