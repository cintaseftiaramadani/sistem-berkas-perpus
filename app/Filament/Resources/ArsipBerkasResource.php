<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArsipBerkasResource\Pages;
use App\Models\ArsipBerkas;
use App\Models\KlasifikasiDdc;
use App\Services\ArsipService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class ArsipBerkasResource extends Resource
{
    protected static ?string $model = ArsipBerkas::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Arsip Berkas';
    protected static ?string $pluralModelLabel = 'Arsip Berkas';
    protected static ?string $navigationGroup = 'Manajemen Arsip';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Metadata Dokumen (Terindeks B-Tree & Full-Text)')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('kode_berkas')
                        ->label('Kode Berkas')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Otomatis saat disimpan')
                        ->visibleOn('edit'),
                    Forms\Components\Select::make('klasifikasi_ddc_id')
                        ->label('Klasifikasi DDC')
                        ->options(fn() => KlasifikasiDdc::orderBy('kode_ddc')->get()
                            ->mapWithKeys(fn($d) => [$d->id => "{$d->kode_ddc} - {$d->nama_kelas}"]))
                        ->searchable()
                        ->required(),
                    Forms\Components\TextInput::make('judul')
                        ->label('Judul Dokumen')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('penulis')
                        ->label('Penulis / Penyusun')
                        ->required()
                        ->maxLength(150),
                    Forms\Components\TextInput::make('tahun_terbit')
                        ->label('Tahun Terbit')
                        ->numeric()
                        ->minValue(1900)
                        ->maxValue(2100)
                        ->default((int) date('Y'))
                        ->required(),
                    Forms\Components\Textarea::make('ringkasan_isi')
                        ->label('Ringkasan / Abstrak (Full-Text Index)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\Select::make('status_retensi')
                        ->label('Status Retensi')
                        ->options([
                            'aktif' => 'Aktif',
                            'inaktif' => 'Inaktif',
                        ])
                        ->default('aktif')
                        ->required()
                        ->disabled(fn(?ArsipBerkas $record) => $record?->status_retensi === 'musnah')
                        ->helperText('Untuk memusnahkan berkas, gunakan tombol "Musnahkan" pada tabel.'),
                ]),

            Forms\Components\Section::make('Unggah Berkas Fisik')
                ->schema([
                    Forms\Components\FileUpload::make('temp_file')
                        ->label('File Dokumen (PDF / DOCX / JPG / PNG, maks 20 MB)')
                        ->disk('local')
                        ->directory('tmp-arsip')
                        ->storeFileNamesIn('nama_file_asli')
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'image/jpeg',
                            'image/png',
                        ])
                        ->maxSize(20480)
                        ->required(fn(string $operation): bool => $operation === 'create')
                        ->helperText('File akan dipindahkan ke storage/app/public/arsip/{DDC}/{Tahun}/ & dihitung SHA-256 otomatis.'),
                ]),

            Forms\Components\Section::make('Informasi Integritas & Lokasi Fisik')
                ->columns(2)
                ->visibleOn('edit')
                ->schema([
                    Forms\Components\Placeholder::make('path_info')
                        ->label('Path Fisik')
                        ->content(fn(ArsipBerkas $record) => $record->path_fisik),
                    Forms\Components\Placeholder::make('ukuran_info')
                        ->label('Ukuran Berkas')
                        ->content(fn(ArsipBerkas $record) => $record->ukuran_label),
                    Forms\Components\Placeholder::make('sha256_info')
                        ->label('Checksum SHA-256')
                        ->content(fn(ArsipBerkas $record) => $record->checksum_sha256)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('kode_berkas')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->limit(38)
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $search = trim($search);
                        if (mb_strlen($search) >= 3) {
                            return $query->whereFullText(['judul', 'ringkasan_isi'], $search);
                        }
                        return $query->where('judul', 'like', "%{$search}%");
                    }),
                Tables\Columns\TextColumn::make('penulis')
                    ->label('Penulis')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('klasifikasiDdc.kode_ddc')
                    ->label('DDC')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun_terbit')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('ukuran_label')
                    ->label('Ukuran'),
                Tables\Columns\TextColumn::make('status_integritas')
                    ->label('Integritas')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'valid' => 'success',
                        'corrupt' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status_retensi')
                    ->label('Retensi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'aktif' => 'success',
                        'inaktif' => 'warning',
                        'musnah' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_retensi')
                    ->label('Status Retensi')
                    ->options([
                        'aktif' => 'Aktif',
                        'inaktif' => 'Inaktif',
                        'musnah' => 'Musnah',
                    ]),
                Tables\Filters\SelectFilter::make('klasifikasi_ddc_id')
                    ->label('Kelas DDC')
                    ->relationship('klasifikasiDdc', 'kode_ddc'),
                Tables\Filters\SelectFilter::make('status_integritas')
                    ->label('Status Integritas')
                    ->options([
                        'valid' => 'Valid',
                        'corrupt' => 'Corrupt',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('cek_integritas')
                    ->label('Cek Hash')
                    ->icon('heroicon-o-shield-check')
                    ->color('info')
                    ->action(function (ArsipBerkas $record): void {
                        $hasil = ArsipService::verifikasiIntegritas($record);
                        Notification::make()
                            ->title($hasil['valid'] ? 'Checksum Cocok' : 'Integritas Bermasalah!')
                            ->body($hasil['pesan'])
                            ->status($hasil['valid'] ? 'success' : 'danger')
                            ->send();
                    }),
                Tables\Actions\Action::make('lihat_qr')
                    ->label('QR')
                    ->icon('heroicon-o-qr-code')
                    ->modalHeading(fn(ArsipBerkas $record) => "Label QR: {$record->kode_berkas}")
                    ->modalContent(fn(ArsipBerkas $record) => view('arsip.qr-modal', ['arsip' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
                Tables\Actions\Action::make('unduh')
                    ->label('Unduh')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn(ArsipBerkas $record) => route('arsip.unduh', $record->kode_berkas))
                    ->openUrlInNewTab()
                    ->visible(fn(ArsipBerkas $record): bool => $record->status_retensi !== 'musnah'),
                Tables\Actions\Action::make('musnahkan')
                    ->label('Musnahkan')
                    ->icon('heroicon-o-archive-box-x-mark')
                    ->color('danger')
                    ->visible(function (ArsipBerkas $record): bool {
                        /** @var \App\Models\User|null $user */
                        $user = Auth::user();

                        return $record->status_retensi !== 'musnah' && (bool) $user?->isKepalaPerpus();
                    })
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\Textarea::make('alasan_musnah')
                            ->label('Alasan Pemusnahan')
                            ->required()
                            ->default('Masa retensi arsip telah berakhir.'),
                    ])
                    ->action(function (ArsipBerkas $record, array $data): void {
                        ArsipService::musnahkan($record, $data['alasan_musnah']);
                        Notification::make()
                            ->title('Berkas Dimusnahkan')
                            ->body("File dipindahkan ke zona privat musnah/{$record->tahun_terbit}.")
                            ->warning()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (ArsipBerkas $record): void {
                        ArsipService::log($record, $record->kode_berkas, 'DELETE', "Menghapus arsip '{$record->judul}' beserta file fisik.");
                        ArsipService::hapusFileFisik($record);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('cek_integritas_massal')
                        ->label('Cek Integritas Massal (SHA-256)')
                        ->icon('heroicon-o-shield-check')
                        ->color('info')
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $valid = 0;
                            $corrupt = 0;

                            foreach ($records as $record) {
                                $hasil = ArsipService::verifikasiIntegritas($record);
                                $hasil['valid'] ? $valid++ : $corrupt++;
                            }

                            Notification::make()
                                ->title('Verifikasi Massal Selesai')
                                ->body("Valid: {$valid} berkas | Corrupt / Hilang: {$corrupt} berkas.")
                                ->status($corrupt > 0 ? 'warning' : 'success')
                                ->send();
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArsipBerkas::route('/'),
            'create' => Pages\CreateArsipBerkas::route('/create'),
            'edit' => Pages\EditArsipBerkas::route('/{record}/edit'),
        ];
    }
}
