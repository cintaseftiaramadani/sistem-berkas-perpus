<x-filament-panels::page>
    <style>
        .ix-box {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 18px;
            overflow-x: auto;
        }

        .dark .ix-box {
            background: #0f172a;
            border-color: #1e293b;
            color: #f1f5f9;
        }

        .ix-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .ix-input {
            flex: 1;
            min-width: 220px;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
        }

        .ix-btn {
            padding: 9px 18px;
            background: #4338ca;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }

        .ix-sql {
            font-family: ui-monospace, monospace;
            font-size: 12px;
            background: #f1f5f9;
            padding: 8px 10px;
            border-radius: 6px;
            margin: 8px 0 12px;
            word-break: break-word;
        }

        .dark .ix-sql {
            background: #1e293b;
            color: #cbd5e1;
        }

        .ix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .ix-table th,
        .ix-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
        }

        .dark .ix-table th,
        .dark .ix-table td {
            border-color: #334155;
        }

        .ix-table th {
            background: #f8fafc;
            font-weight: 700;
        }

        .dark .ix-table th {
            background: #1e293b;
        }

        .ix-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #dbeafe;
            color: #1e40af;
        }

        .ix-ok {
            background: #dcfce7;
            color: #166534;
        }

        .ix-warn {
            background: #fef3c7;
            color: #92400e;
        }
    </style>

    <div class="ix-box">
        <form wire:submit.prevent="jalankanUji" class="ix-form">
            <label for="kw" style="font-weight:600; font-size:13px;">Kata kunci uji Full-Text:</label>
            <input id="kw" type="text" wire:model="kataKunci" class="ix-input" placeholder="contoh: sistem berkas">
            <button type="submit" class="ix-btn">Jalankan Ulang EXPLAIN</button>
        </form>
        <p style="font-size:12px; opacity:.75; margin:8px 0 0;">
            Catatan: pada tabel berisi sedikit baris (±24 data), optimizer MariaDB kadang tetap memilih <code>ALL</code> untuk query tertentu karena membaca 1 halaman penuh dianggap lebih murah dari index lookup.
        </p>
    </div>

    @foreach ($hasilUji as $uji)
    <div class="ix-box">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
            <h3 style="margin:0; font-size:15px; font-weight:700;">{{ $uji['judul'] }}</h3>
            <span class="ix-pill">{{ $uji['jumlah_hasil'] }} hasil · {{ $uji['waktu_ms'] }} ms</span>
        </div>
        <div class="ix-sql">{{ $uji['sql'] }} <br><small>Params: [{{ $uji['bindings'] }}]</small></div>

        <table class="ix-table">
            <thead>
                <tr>
                    <th>type</th>
                    <th>possible_keys</th>
                    <th>key (dipakai)</th>
                    <th>key_len</th>
                    <th>ref</th>
                    <th>rows</th>
                    <th>Extra</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($uji['explain'] as $ex)
                @php $isScan = ($ex['type'] ?? '') === 'ALL'; @endphp
                <tr>
                    <td><span class="ix-pill {{ $isScan ? 'ix-warn' : 'ix-ok' }}">{{ $ex['type'] ?? '-' }}</span></td>
                    <td>{{ $ex['possible_keys'] ?? 'NULL' }}</td>
                    <td><strong>{{ $ex['key'] ?? 'NULL' }}</strong></td>
                    <td>{{ $ex['key_len'] ?? '-' }}</td>
                    <td>{{ $ex['ref'] ?? '-' }}</td>
                    <td>{{ $ex['rows'] ?? '-' }}</td>
                    <td>{{ $ex['Extra'] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    <div class="ix-box">
        <h3 style="margin:0 0 10px; font-size:15px; font-weight:700;">Daftar Indeks Fisik pada Tabel <code>arsip_berkas</code> (SHOW INDEX)</h3>
        <table class="ix-table">
            <thead>
                <tr>
                    <th>Key_name</th>
                    <th>Column_name</th>
                    <th>Seq_in_index</th>
                    <th>Non_unique</th>
                    <th>Index_type</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($indexes as $ix)
                <tr>
                    <td><strong>{{ $ix['Key_name'] }}</strong></td>
                    <td>{{ $ix['Column_name'] }}</td>
                    <td>{{ $ix['Seq_in_index'] }}</td>
                    <td>{{ $ix['Non_unique'] ? 'Ya (Index)' : 'Tidak (Unique/PK)' }}</td>
                    <td><span class="ix-pill">{{ $ix['Index_type'] }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>