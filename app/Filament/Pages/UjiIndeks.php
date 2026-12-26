<?php

namespace App\Filament\Pages;

use App\Models\ArsipBerkas;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class UjiIndeks extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bolt';
    protected static ?string $navigationGroup = 'Alat Sistem Berkas';
    protected static ?string $navigationLabel = 'Uji Indeks (EXPLAIN)';
    protected static ?string $title = 'Pembuktian B-Tree & Full-Text Index (EXPLAIN)';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.uji-indeks';

    public string $kataKunci = 'sistem berkas';

    public function jalankanUji(): void
    {
        $this->kataKunci = trim($this->kataKunci) ?: 'arsip';
    }

    protected function getViewData(): array
    {
        $sampleKode = ArsipBerkas::value('kode_berkas') ?? 'ARC-000-2026-0001';
        $keyword = trim($this->kataKunci) ?: 'arsip';

        $skenario = [
            [
                'judul' => '1. Unique B-Tree Lookup (Scan QR Code)',
                'sql' => 'SELECT id, kode_berkas, judul FROM arsip_berkas WHERE kode_berkas = ?',
                'bindings' => [$sampleKode],
            ],
            [
                'judul' => '2. Composite B-Tree (status_retensi + tahun_terbit)',
                'sql' => 'SELECT id, kode_berkas, judul FROM arsip_berkas WHERE status_retensi = ? AND tahun_terbit = ?',
                'bindings' => ['aktif', 2026],
            ],
            [
                'judul' => '3. Single B-Tree Index (penulis)',
                'sql' => 'SELECT id, kode_berkas, judul FROM arsip_berkas WHERE penulis = ?',
                'bindings' => ['Rizki Pratama'],
            ],
            [
                'judul' => '4. Full-Text Index (MATCH judul, ringkasan_isi)',
                'sql' => 'SELECT id, kode_berkas, judul FROM arsip_berkas WHERE MATCH(judul, ringkasan_isi) AGAINST(? IN NATURAL LANGUAGE MODE)',
                'bindings' => [$keyword],
            ],
        ];

        $hasilUji = [];
        foreach ($skenario as $s) {
            $explain = DB::select('EXPLAIN ' . $s['sql'], $s['bindings']);

            $start = microtime(true);
            $rows = DB::select($s['sql'], $s['bindings']);
            $ms = round((microtime(true) - $start) * 1000, 3);

            $hasilUji[] = [
                'judul' => $s['judul'],
                'sql' => $s['sql'],
                'bindings' => implode(', ', $s['bindings']),
                'explain' => array_map(fn($r) => (array) $r, $explain),
                'jumlah_hasil' => count($rows),
                'waktu_ms' => $ms,
                'contoh' => array_slice(array_map(fn($r) => (array) $r, $rows), 0, 5),
            ];
        }

        $indexes = array_map(
            fn($r) => (array) $r,
            DB::select('SHOW INDEX FROM arsip_berkas')
        );

        return compact('hasilUji', 'indexes');
    }
}
