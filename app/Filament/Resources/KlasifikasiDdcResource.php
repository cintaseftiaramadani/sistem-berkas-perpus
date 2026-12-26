<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KlasifikasiDdcResource\Pages;
use App\Models\KlasifikasiDdc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KlasifikasiDdcResource extends Resource
{
    protected static ?string $model = KlasifikasiDdc::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationLabel = 'Klasifikasi DDC';
    protected static ?string $pluralModelLabel = 'Klasifikasi DDC';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Manajemen Arsip';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('kode_ddc')
                ->label('Kode DDC (3 digit)')
                ->required()
                ->length(3)
                ->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('nama_kelas')
                ->label('Nama Kelas')
                ->required()
                ->maxLength(100),
            Forms\Components\TextInput::make('default_retensi_tahun')
                ->label('Masa Retensi Default (Tahun)')
                ->numeric()
                ->default(5)
                ->minValue(1)
                ->maxValue(50)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_ddc')->label('Kode')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nama_kelas')->label('Nama Kelas')->searchable(),
                Tables\Columns\TextColumn::make('default_retensi_tahun')->label('Retensi (Thn)')->suffix(' tahun'),
                Tables\Columns\TextColumn::make('arsip_berkas_count')->counts('arsipBerkas')->label('Jumlah Berkas'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKlasifikasiDdcs::route('/'),
            'create' => Pages\CreateKlasifikasiDdc::route('/create'),
            'edit' => Pages\EditKlasifikasiDdc::route('/{record}/edit'),
        ];
    }
}
