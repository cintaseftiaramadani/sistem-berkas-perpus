<?php

namespace App\Filament\Widgets;

use App\Models\KlasifikasiDdc;
use Filament\Widgets\ChartWidget;

class ArsipPerDdcChart extends ChartWidget
{
    protected static ?string $heading = 'Arsip per Kelas DDC';
    protected static ?int $sort = 3;
    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $rows = KlasifikasiDdc::withCount('arsipBerkas')
            ->orderBy('kode_ddc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Dokumen',
                    'data' => $rows->pluck('arsip_berkas_count')->map(fn($v) => (int) $v)->all(),
                    'backgroundColor' => '#6366f1',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $rows->pluck('kode_ddc')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
