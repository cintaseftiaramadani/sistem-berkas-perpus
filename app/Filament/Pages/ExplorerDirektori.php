<?php

namespace App\Filament\Pages;

use App\Models\ArsipBerkas;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ExplorerDirektori extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-folder-open';
    protected static ?string $navigationGroup = 'Alat Sistem Berkas';
    protected static ?string $navigationLabel = 'Explorer Direktori';
    protected static ?string $title = 'Explorer Direktori Hierarkis (DDC / Tahun)';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.explorer-direktori';

    protected function getViewData(): array
    {
        $dbMap = ArsipBerkas::all()->keyBy('path_fisik');

        return [
            'treePublik' => $this->buildTree('public', 'arsip', $dbMap),
            'treeMusnah' => $this->buildTree('local', 'musnah', $dbMap),
            'rootPublik' => Storage::disk('public')->path('arsip'),
            'rootMusnah' => Storage::disk('local')->path('musnah'),
        ];
    }

    /**
     * @param  Collection<string, ArsipBerkas>  $dbMap
     */
    private function buildTree(string $disk, string $baseFolder, Collection $dbMap): array
    {
        $storage = Storage::disk($disk);
        if (! $storage->exists($baseFolder)) {
            return [];
        }

        $tree = [];
        $files = $storage->allFiles($baseFolder);
        sort($files);

        foreach ($files as $path) {
            $parts = explode('/', $path);
            if ($baseFolder === 'arsip' && count($parts) >= 4) {
                $group = 'DDC ' . $parts[1];
                $sub = $parts[2];
                $name = $parts[3];
            } elseif ($baseFolder === 'musnah' && count($parts) >= 3) {
                $group = 'Zona Musnah';
                $sub = $parts[1];
                $name = $parts[2];
            } else {
                $group = 'Lainnya';
                $sub = '-';
                $name = basename($path);
            }

            $record = $dbMap->get($path);

            $tree[$group][$sub][] = [
                'name' => $name,
                'path' => $path,
                'size' => $storage->size($path),
                'kode' => $record?->kode_berkas,
                'integritas' => $record?->status_integritas,
                'retensi' => $record?->status_retensi,
                'terdaftar' => $record !== null,
            ];
        }

        return $tree;
    }
}
