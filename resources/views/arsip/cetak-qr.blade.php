<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Label {{ $arsip->kode_berkas }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding: 32px;
        }

        .label-card {
            border: 2px dashed #333;
            padding: 20px;
            width: 320px;
            text-align: center;
        }

        img {
            width: 200px;
            height: 200px;
        }

        .kode {
            font-size: 18px;
            font-weight: bold;
            margin: 8px 0 4px;
        }

        .meta {
            font-size: 12px;
            color: #444;
            margin: 2px 0;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="label-card">
        <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px;">Arsip Perpustakaan UNBARA</div>
        @if ($arsip->qr_path)
        <img src="{{ asset('storage/' . $arsip->qr_path) }}" alt="QR {{ $arsip->kode_berkas }}">
        @endif
        <div class="kode">{{ $arsip->kode_berkas }}</div>
        <div class="meta">{{ $arsip->judul }}</div>
        <div class="meta">DDC {{ $arsip->klasifikasiDdc->kode_ddc }} · Tahun {{ $arsip->tahun_terbit }}</div>
        <br>
        <button onclick="window.print()">Cetak Label</button>
    </div>
</body>

</html>