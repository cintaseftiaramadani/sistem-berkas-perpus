<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages;
use App\Models\AuditLog;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Audit Trail I/O';
    protected static ?string $pluralModelLabel = 'Audit Trail I/O';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Log & Laporan';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Waktu')->dateTime('d M Y H:i:s')->sortable(),
                Tables\Columns\TextColumn::make('kode_berkas_snapshot')->label('Kode Berkas')->searchable(),
                Tables\Columns\TextColumn::make('aksi')->label('Operasi')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'CREATE' => 'success',
                        'READ' => 'info',
                        'UPDATE' => 'warning',
                        'VERIFY' => 'primary',
                        'RETENSI' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('user.name')->label('Pengguna')->default('Publik / Scan QR'),
                Tables\Columns\TextColumn::make('ip_address')->label('IP Address'),
                Tables\Columns\TextColumn::make('deskripsi')->label('Keterangan')->wrap()->limit(80),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('aksi')
                    ->options([
                        'CREATE' => 'CREATE',
                        'READ' => 'READ',
                        'UPDATE' => 'UPDATE',
                        'DELETE' => 'DELETE',
                        'VERIFY' => 'VERIFY',
                        'RETENSI' => 'RETENSI',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAuditLogs::route('/'),
        ];
    }
}
