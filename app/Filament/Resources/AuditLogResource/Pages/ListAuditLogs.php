<?php

namespace App\Filament\Resources\AuditLogResource\Pages;

use App\Filament\Resources\AuditLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAuditLogs extends ListRecords
{
    protected static string $resource = AuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_audit')
                ->label('Cetak Log Audit')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(route('arsip.laporan-audit'))
                ->openUrlInNewTab(),
        ];
    }
}
