<?php

namespace App\Filament\Widgets;

use App\Models\AuditLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentAuditLogsWidget extends BaseWidget
{
    protected static ?string $heading = 'Aktivitas I/O Terakhir (Audit Trail)';
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(AuditLog::query()->with('user')->latest('created_at')->limit(8))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i:s'),
                Tables\Columns\TextColumn::make('kode_berkas_snapshot')
                    ->label('Kode Berkas')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('aksi')
                    ->label('Operasi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'CREATE' => 'success',
                        'READ' => 'info',
                        'UPDATE' => 'warning',
                        'VERIFY' => 'primary',
                        'RETENSI' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->default('Publik / Scan QR'),
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP'),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Keterangan')
                    ->limit(70)
                    ->wrap(),
            ]);
    }
}
