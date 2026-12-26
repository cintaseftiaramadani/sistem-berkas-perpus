<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi {{ $arsip->kode_berkas }} — Arsip UNBARA</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            padding: 28px 16px;
            color: #0f172a;
        }

        .card {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .08);
            border: 1px solid #e2e8f0;
        }

        .top {
            background: #1e1b4b;
            color: #fff;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .top h1 {
            margin: 0;
            font-size: 20px;
        }

        .top a {
            color: #c7d2fe;
            font-size: 13px;
            text-decoration: none;
        }

        .body {
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr 200px;
            gap: 24px;
        }

        @media (max-width: 680px) {
            .body {
                grid-template-columns: 1fr;
            }
        }

        .badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .valid {
            background: #dcfce7;
            color: #166534;
        }

        .corrupt {
            background: #fee2e2;
            color: #991b1b;
        }

        .info {
            background: #e0f2fe;
            color: #075985;
        }

        .warn {
            background: #fef3c7;
            color: #92400e;
        }

        .row {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 0;
            font-size: 14px;
        }

        .label {
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 3px;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, monospace;
            font-size: 12px;
            word-break: break-all;
            background: #f8fafc;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .qr-box {
            text-align: center;
            border: 1px dashed #cbd5e1;
            padding: 14px;
            border-radius: 10px;
            height: fit-content;
        }

        .qr-box img {
            width: 164px;
            height: 164px;
        }

        .btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #4338ca;
            color: #fff;
        }

        .btn-outline {
            background: #fff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="top">
            <div>
                <div style="font-size:11px; opacity:.8; letter-spacing:1px;">VERIFIKASI KEASLIAN DOKUMEN</div>
                <h1>{{ $arsip->kode_berkas }}</h1>
            </div>
            <a href="{{ route('arsip.portal') }}">&larr; Kembali ke Portal</a>
        </div>

        <div class="body">
            <div>
                <div class="badges">
                    <span class="badge {{ $arsip->status_integritas === 'valid' ? 'valid' : 'corrupt' }}">
                        SHA-256: {{ strtoupper($arsip->status_integritas) }}
                    </span>
                    <span class="badge {{ $arsip->status_retensi === 'aktif' ? 'info' : ($arsip->status_retensi === 'inaktif' ? 'warn' : 'corrupt') }}">
                        Retensi: {{ strtoupper($arsip->status_retensi) }}
                    </span>
                </div>

                <div class="row">
                    <div class="label">Judul Dokumen</div><strong>{{ $arsip->judul }}</strong>
                </div>
                <div class="row">
                    <div class="label">Penulis / Tahun</div>{{ $arsip->penulis }} ({{ $arsip->tahun_terbit }})
                </div>
                <div class="row">
                    <div class="label">Klasifikasi DDC</div>{{ $arsip->klasifikasiDdc->kode_ddc }} — {{ $arsip->klasifikasiDdc->nama_kelas }}
                </div>
                <div class="row">
                    <div class="label">Ukuran & Format</div>{{ $arsip->ukuran_label }} · {{ strtoupper($arsip->ekstensi) }} ({{ $arsip->mime_type }})
                </div>
                <div class="row">
                    <div class="label">Path Hierarkis</div>
                    <div class="mono">{{ $arsip->path_fisik }}</div>
                </div>
                <div class="row">
                    <div class="label">Sidik Jari Digital (SHA-256)</div>
                    <div class="mono" id="shaHash">{{ $arsip->checksum_sha256 }}</div>
                </div>

                <div class="btns">
                    @if ($arsip->status_retensi !== 'musnah')
                    <a class="btn btn-primary" href="{{ route('arsip.unduh', $arsip->kode_berkas) }}">Unduh Dokumen</a>
                    @endif
                    <a class="btn btn-outline" href="{{ route('arsip.cetak-qr', $arsip->kode_berkas) }}" target="_blank">Cetak Label QR</a>
                    <button class="btn btn-outline" onclick="navigator.clipboard.writeText(document.getElementById('shaHash').innerText); this.innerText='Tersalin!';">Salin Hash</button>
                </div>

                @if ($arsip->status_retensi === 'musnah')
                <p style="color:#991b1b; font-size:13px; margin-top:14px;">Berkas ini berstatus <strong>MUSNAH</strong> dan dipindahkan ke direktori privat sehingga akses unduhan publik dikunci.</p>
                @endif
            </div>

            <div class="qr-box">
                @if ($arsip->qr_path)
                <img src="{{ asset('storage/' . $arsip->qr_path) }}" alt="QR {{ $arsip->kode_berkas }}">
                @endif
                <div style="font-size:12px; font-weight:700; margin-top:6px;">{{ $arsip->kode_berkas }}</div>
                <div style="font-size:11px; color:#64748b;">Pindai untuk cek ulang metadata & integritas</div>
            </div>
        </div>
    </div>
</body>

</html>