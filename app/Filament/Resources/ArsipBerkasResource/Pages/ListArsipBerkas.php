<?php

namespace App\Filament\Resources\ArsipBerkasResource\Pages;

use App\Filament\Resources\ArsipBerkasResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListArsipBerkas extends ListRecords
{
    protected static string $resource = ArsipBerkasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_laporan')
                ->label('Cetak Rekap Arsip')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('arsip.laporan'))
                ->openUrlInNewTab(),
            Actions\CreateAction::make(),
        ];
    }
}
