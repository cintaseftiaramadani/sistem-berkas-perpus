<?php

namespace App\Filament\Resources\KlasifikasiDdcResource\Pages;

use App\Filament\Resources\KlasifikasiDdcResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKlasifikasiDdc extends EditRecord
{
    protected static string $resource = KlasifikasiDdcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
