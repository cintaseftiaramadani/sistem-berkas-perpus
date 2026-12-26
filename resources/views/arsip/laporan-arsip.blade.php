<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Arsip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            color: #111827;
            font-size: 12px;
        }

        .kop {
            border-bottom: 3px double #111827;
            padding-bottom: 10px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: end;
        }

        .kop h2 {
            margin: 0 0 4px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
            font-size: 11px;
            text-transform: uppercase;
        }

        .mono {
            font-family: monospace;
            font-size: 10px;
        }

        .toolbar {
            margin-bottom: 16px;
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 14px;
            background: #1e1b4b;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }

        @media print {
            .toolbar {
                display: none;
            }

            body {
                margin: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <a class="btn" style="background:#64748b;" href="/admin/arsip-berkas">Kembali ke Panel</a>
    </div>

    <div class="kop">
        <div>
            <h2>REKAPITULASI SISTEM PEMBERKASAN PERPUSTAKAAN</h2>
            <div>Program Studi Informatika · Universitas Baturaja</div>
        </div>
        <div style="text-align:right; font-size:11px;">
            Dicetak: {{ now()->format('d M Y H:i') }} WIB<br>
            Total Berkas: {{ $arsipList->count() }} ({{ number_format($totalBytes / 1024, 1) }} KB)
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Berkas</th>
                <th>Judul & Penulis</th>
                <th>DDC / Thn</th>
                <th>Ukuran</th>
                <th>SHA-256 (16 char)</th>
                <th>Integritas</th>
                <th>Retensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($arsipList as $idx => $a)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td class="mono">{{ $a->kode_berkas }}</td>
                <td><strong>{{ $a->judul }}</strong><br><span style="color:#4b5563;">{{ $a->penulis }}</span></td>
                <td>{{ $a->klasifikasiDdc->kode_ddc }} / {{ $a->tahun_terbit }}</td>
                <td>{{ number_format($a->ukuran_bytes) }} B</td>
                <td class="mono">{{ substr($a->checksum_sha256, 0, 16) }}…</td>
                <td>{{ strtoupper($a->status_integritas) }}</td>
                <td>{{ strtoupper($a->status_retensi) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>