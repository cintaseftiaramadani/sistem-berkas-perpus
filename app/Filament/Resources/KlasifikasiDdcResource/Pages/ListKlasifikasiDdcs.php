<?php

namespace App\Filament\Resources\KlasifikasiDdcResource\Pages;

use App\Filament\Resources\KlasifikasiDdcResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKlasifikasiDdcs extends ListRecords
{
    protected static string $resource = KlasifikasiDdcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
