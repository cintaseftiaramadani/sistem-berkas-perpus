<x-filament-panels::page>
    <style>
        .sb-box {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .dark .sb-box {
            background: #0f172a;
            border-color: #1e293b;
            color: #f1f5f9;
        }

        .sb-path {
            font-family: ui-monospace, SFMono-Regular, monospace;
            font-size: 12px;
            background: #f1f5f9;
            padding: 6px 10px;
            border-radius: 6px;
            margin: 8px 0 14px;
            word-break: break-all;
        }

        .dark .sb-path {
            background: #1e293b;
            color: #cbd5e1;
        }

        .sb-title {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .sb-tree details {
            margin-left: 14px;
            margin-top: 6px;
        }

        .sb-tree summary {
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            padding: 4px 0;
        }

        .sb-file {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 8px 12px;
            margin: 4px 0 4px 20px;
            border-left: 2px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 0 6px 6px 0;
            font-size: 13px;
        }

        .dark .sb-file {
            background: #1e293b;
            border-left-color: #475569;
        }

        .sb-mono {
            font-family: ui-monospace, monospace;
            font-size: 12px;
            word-break: break-all;
        }

        .sb-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-block;
        }

        .sb-ok {
            background: #dcfce7;
            color: #166534;
        }

        .sb-err {
            background: #fee2e2;
            color: #991b1b;
        }

        .sb-warn {
            background: #fef3c7;
            color: #92400e;
        }

        .sb-gray {
            background: #e2e8f0;
            color: #334155;
        }
    </style>

    <div class="sb-box">
        <h3 class="sb-title">1. Direktori Aktif & Inaktif (Disk Public)</h3>
        <div class="sb-path">{{ $rootPublik }}</div>

        <div class="sb-tree">
            @forelse ($treePublik as $ddc => $years)
            <details open>
                <summary>{{ $ddc }} ({{ collect($years)->flatten(1)->count() }} file)</summary>
                @foreach ($years as $year => $files)
                <details open>
                    <summary>{{ $year }} ({{ count($files) }} file)</summary>
                    @foreach ($files as $f)
                    <div class="sb-file">
                        <div>
                            <div class="sb-mono">{{ $f['name'] }}</div>
                            <div style="font-size:11px; opacity:.75;">{{ number_format($f['size']) }} bytes {{ $f['kode'] ? '· ' . $f['kode'] : '' }}</div>
                        </div>
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            @if ($f['terdaftar'])
                            <span class="sb-badge {{ $f['retensi'] === 'aktif' ? 'sb-ok' : 'sb-warn' }}">{{ strtoupper($f['retensi']) }}</span>
                            <span class="sb-badge {{ $f['integritas'] === 'valid' ? 'sb-ok' : 'sb-err' }}">{{ strtoupper($f['integritas']) }}</span>
                            @else
                            <span class="sb-badge sb-gray">Tidak Terdaftar di DB</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </details>
                @endforeach
            </details>
            @empty
            <p style="font-size:13px; opacity:.7;">Belum ada file di direktori arsip publik.</p>
            @endforelse
        </div>
    </div>

    <div class="sb-box">
        <h3 class="sb-title">2. Zona Isolasi Musnah (Disk Privat — Tidak Bisa Diakses Publik)</h3>
        <div class="sb-path">{{ $rootMusnah }}</div>

        <div class="sb-tree">
            @forelse ($treeMusnah as $group => $years)
            @foreach ($years as $year => $files)
            <details open>
                <summary>{{ $year }} ({{ count($files) }} file terisolasi)</summary>
                @foreach ($files as $f)
                <div class="sb-file">
                    <div>
                        <div class="sb-mono">{{ $f['name'] }}</div>
                        <div style="font-size:11px; opacity:.75;">{{ number_format($f['size']) }} bytes {{ $f['kode'] ? '· ' . $f['kode'] : '' }}</div>
                    </div>
                    <span class="sb-badge sb-err">MUSNAH (PRIVAT)</span>
                </div>
                @endforeach
            </details>
            @endforeach
            @empty
            <p style="font-size:13px; opacity:.7;">Belum ada berkas yang dipindahkan ke zona musnah.</p>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>