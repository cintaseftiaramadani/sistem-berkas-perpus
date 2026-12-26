<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Audit Trail I/O</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            color: #111827;
            font-size: 11px;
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
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e5e7eb;
            font-size: 10px;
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
        <a class="btn" style="background:#64748b;" href="/admin/audit-logs">Kembali ke Panel</a>
    </div>

    <div class="kop">
        <div>
            <h2>LAPORAN AUDIT TRAIL OPERASI I/O BERKAS</h2>
            <div>Program Studi Informatika · Universitas Baturaja (Maks. 300 Log Terbaru)</div>
        </div>
        <div style="text-align:right;">Dicetak: {{ now()->format('d M Y H:i') }} WIB</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Kode Berkas</th>
                <th>Aksi</th>
                <th>Pengguna</th>
                <th>IP Address</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $log)
            <tr>
                <td class="mono" style="white-space:nowrap;">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                <td class="mono">{{ $log->kode_berkas_snapshot }}</td>
                <td><strong>{{ $log->aksi }}</strong></td>
                <td>{{ $log->user?->name ?? 'Publik / QR' }}</td>
                <td class="mono">{{ $log->ip_address }}</td>
                <td>{{ $log->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>