<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Arsip Digital — Perpustakaan UNBARA</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        header {
            background: linear-gradient(135deg, #1e1b4b, #4338ca);
            color: #fff;
            padding: 20px 24px 56px;
        }

        .wrap {
            max-width: 1120px;
            margin: 0 auto;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            font-weight: 800;
            font-size: 18px;
            letter-spacing: .3px;
        }

        .nav-btn {
            background: rgba(255, 255, 255, .15);
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, .25);
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, .25);
        }

        .hero {
            margin-top: 28px;
        }

        .hero h1 {
            margin: 0 0 8px;
            font-size: clamp(24px, 4vw, 36px);
        }

        .hero p {
            margin: 0;
            opacity: .88;
            max-width: 680px;
            line-height: 1.5;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
            font-size: 13px;
        }

        .stat-pill {
            background: rgba(255, 255, 255, .12);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .search-card {
            background: #fff;
            border-radius: 14px;
            padding: 18px;
            margin-top: -32px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .08);
            display: grid;
            grid-template-columns: 2fr 1fr 140px auto;
            gap: 10px;
        }

        @media (max-width: 820px) {
            .search-card {
                grid-template-columns: 1fr;
            }
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
        }

        .btn-search {
            background: #4338ca;
            color: #fff;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-search:hover {
            background: #3730a3;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
            margin: 24px 0;
        }

        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .badges {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
        }

        .b-ddc {
            background: #e0e7ff;
            color: #3730a3;
        }

        .b-aktif {
            background: #d1fae5;
            color: #065f46;
        }

        .b-inaktif {
            background: #fef3c7;
            color: #92400e;
        }

        .b-valid {
            background: #dcfce7;
            color: #166534;
        }

        .b-corrupt {
            background: #fee2e2;
            color: #991b1b;
        }

        .card h3 {
            margin: 8px 0 4px;
            font-size: 16px;
            line-height: 1.35;
        }

        .meta {
            font-size: 12px;
            color: #64748b;
        }

        .desc {
            font-size: 13px;
            color: #334155;
            line-height: 1.45;
            margin: 8px 0 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .actions {
            display: flex;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
        }

        .link-btn {
            flex: 1;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 10px;
            border-radius: 7px;
        }

        .btn-outline {
            border: 1px solid #cbd5e1;
            color: #0f172a;
            background: #fff;
        }

        .btn-primary {
            background: #0f172a;
            color: #fff;
        }

        .empty {
            background: #fff;
            border-radius: 12px;
            padding: 48px 20px;
            text-align: center;
            color: #64748b;
            margin: 24px 0;
        }

        .pager {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 40px;
            font-size: 14px;
        }

        .pager a,
        .pager span {
            padding: 6px 12px;
            border-radius: 6px;
            background: #fff;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            color: #0f172a;
        }

        .pager .active {
            background: #4338ca;
            color: #fff;
            border-color: #4338ca;
        }

        footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            padding: 20px;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }

        /* Tur Mini Portal Publik */
        #spt-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(15, 23, 42, .7);
            display: none;
        }

        #spt-spot {
            position: fixed;
            z-index: 9999;
            border-radius: 12px;
            pointer-events: none;
            box-shadow: 0 0 0 9999px rgba(15, 23, 42, .7), 0 0 0 3px #818cf8;
            transition: top .25s ease, left .25s ease, width .25s ease, height .25s ease;
            display: none;
        }

        #spt-card {
            position: fixed;
            z-index: 10000;
            width: min(390px, calc(100vw - 24px));
            background: #fff;
            color: #0f172a;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .35);
            display: none;
        }

        #spt-card h3 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        #spt-card p {
            margin: 0 0 14px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #334155;
        }

        .spt-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .spt-btn {
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .spt-btn-pri {
            background: #4338ca;
            border-color: #4338ca;
            color: #fff;
        }
    </style>
</head>

<body>
    <header>
        <div class="wrap">
            <nav>
                <div class="brand">Sistem Pemberkasan Perpustakaan · UNBARA</div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <button type="button" id="sb-portal-tour-btn" class="nav-btn" style="cursor:pointer;">Panduan</button>
                    <a class="nav-btn" id="sb-portal-admin-link" href="/admin">Panel Pustakawan</a>
                </div>
            </nav>
            <div class="hero">
                <h1>Portal Katalog Arsip Digital</h1>
                <p>Telusuri dokumen perpustakaan terstruktur berdasarkan klasifikasi DDC dan tahun terbit dengan pencarian Full-Text Index serta verifikasi integritas SHA-256.</p>
                <div class="stats">
                    <span class="stat-pill">Arsip Publik: <strong>{{ $statistik['total'] }}</strong></span>
                    <span class="stat-pill">Integritas Valid: <strong>{{ $statistik['valid'] }}</strong></span>
                    <span class="stat-pill">Kelas DDC: <strong>{{ $statistik['ddc'] }}</strong></span>
                </div>
            </div>
        </div>
    </header>

    <main class="wrap" style="padding: 0 24px;">
        <form class="search-card" method="GET" action="{{ route('arsip.portal') }}">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau kata kunci isi (Full-Text Index)...">
            <select name="ddc">
                <option value="">Semua Kelas DDC</option>
                @foreach ($kelasDdc as $k)
                <option value="{{ $k->id }}" @selected((string) $ddcId===(string) $k->id)>{{ $k->kode_ddc }} — {{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <select name="tahun">
                <option value="">Semua Tahun</option>
                @foreach ($daftarTahun as $th)
                <option value="{{ $th }}" @selected((string) $tahun===(string) $th)>{{ $th }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-search">Cari</button>
        </form>

        @if ($arsipList->isEmpty())
        <div class="empty">
            <p><strong>Tidak ada arsip yang cocok.</strong> Coba ubah kata kunci atau reset filter DDC/tahun.</p>
            <a href="{{ route('arsip.portal') }}" style="color:#4338ca; font-weight:600;">Reset Pencarian</a>
        </div>
        @else
        <div class="grid">
            @foreach ($arsipList as $arsip)
            <article class="card">
                <div>
                    <div class="badges">
                        <span class="badge b-ddc">DDC {{ $arsip->klasifikasiDdc->kode_ddc }} · {{ $arsip->tahun_terbit }}</span>
                        <span class="badge {{ $arsip->status_retensi === 'aktif' ? 'b-aktif' : 'b-inaktif' }}">{{ strtoupper($arsip->status_retensi) }}</span>
                        <span class="badge {{ $arsip->status_integritas === 'valid' ? 'b-valid' : 'b-corrupt' }}">{{ strtoupper($arsip->status_integritas) }}</span>
                    </div>
                    <h3>{{ $arsip->judul }}</h3>
                    <div class="meta">{{ $arsip->kode_berkas }} · {{ $arsip->penulis }} · {{ strtoupper($arsip->ekstensi) }}</div>
                    @if ($arsip->ringkasan_isi)
                    <p class="desc">{{ $arsip->ringkasan_isi }}</p>
                    @endif
                </div>
                <div class="actions">
                    <a class="link-btn btn-outline" href="{{ route('arsip.verifikasi', $arsip->kode_berkas) }}">Verifikasi</a>
                    <a class="link-btn btn-primary" href="{{ route('arsip.unduh', $arsip->kode_berkas) }}">Unduh</a>
                </div>
            </article>
            @endforeach
        </div>

        @if ($arsipList->hasPages())
        <div class="pager">
            @if ($arsipList->onFirstPage())
            <span>&laquo;</span>
            @else
            <a href="{{ $arsipList->previousPageUrl() }}">&laquo;</a>
            @endif
            <span class="active">Hal {{ $arsipList->currentPage() }} / {{ $arsipList->lastPage() }}</span>
            @if ($arsipList->hasMorePages())
            <a href="{{ $arsipList->nextPageUrl() }}">&raquo;</a>
            @else
            <span>&raquo;</span>
            @endif
        </div>
        @endif
        @endif
    </main>

    <footer>
        Proyek Tugas Akhir Sistem Berkas · Program Studi Informatika, Universitas Baturaja
    </footer>

    <div id="spt-backdrop"></div>
    <div id="spt-spot"></div>
    <div id="spt-card" role="dialog" aria-modal="true" aria-labelledby="spt-title">
        <h3 id="spt-title"></h3>
        <p id="spt-body"></p>
        <div class="spt-foot">
            <span id="spt-count" style="font-size:12px; color:#64748b; font-weight:600;"></span>
            <div style="display:flex; gap:8px;">
                <button type="button" class="spt-btn" id="spt-close">Tutup</button>
                <button type="button" class="spt-btn spt-btn-pri" id="spt-next">Lanjut</button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const steps = [{
                    sel: null,
                    title: 'Portal Katalog Arsip Digital',
                    body: 'Ini halaman publik bagi pemustaka untuk mencari dokumen perpustakaan tanpa login. Berkas berstatus MUSNAH otomatis disembunyikan.'
                },
                {
                    sel: '.search-card',
                    title: 'Pencarian Full-Text & Filter DDC',
                    body: 'Ketik kata kunci (minimal 3 karakter) untuk menguji pencarian Full-Text Index di judul & abstrak, lalu saring per kelas DDC dan tahun terbit.'
                },
                {
                    sel: '.grid, .empty',
                    title: 'Status Integritas & Verifikasi QR',
                    body: 'Setiap kartu menampilkan kelas DDC, tahun, status retensi, dan hasil cek SHA-256. Klik Verifikasi untuk melihat sidik jari digital & label QR.'
                },
                {
                    sel: '#sb-portal-admin-link',
                    title: 'Panel Pustakawan & Tur Lengkap',
                    body: 'Login ke Panel Pustakawan untuk mencoba Explorer Direktori Hierarkis, Uji Indeks (EXPLAIN), Cek SHA-256 Massal, dan Audit Trail I/O.'
                }
            ];

            const bd = document.getElementById('spt-backdrop');
            const sp = document.getElementById('spt-spot');
            const cd = document.getElementById('spt-card');
            let i = -1;

            function close() {
                bd.style.display = sp.style.display = cd.style.display = 'none';
                i = -1;
            }

            function place() {
                if (i < 0 || !steps[i]) return;
                const s = steps[i];
                document.getElementById('spt-title').textContent = s.title;
                document.getElementById('spt-body').textContent = s.body;
                document.getElementById('spt-count').textContent = (i + 1) + ' / ' + steps.length;
                document.getElementById('spt-next').textContent = i === steps.length - 1 ? 'Selesai' : 'Lanjut';

                const el = s.sel ? document.querySelector(s.sel) : null;
                if (!el) {
                    bd.style.display = 'block';
                    bd.style.background = 'rgba(15,23,42,.7)';
                    sp.style.display = 'none';
                    cd.style.display = 'block';
                    cd.style.transform = 'translate(-50%,-50%)';
                    cd.style.left = '50%';
                    cd.style.top = '50%';
                    return;
                }

                el.scrollIntoView({
                    behavior: 'auto',
                    block: el.offsetHeight < window.innerHeight * 0.7 ? 'center' : 'start'
                });

                setTimeout(() => {
                    if (i < 0 || !steps[i]) return;
                    const r = el.getBoundingClientRect();
                    const vw = window.innerWidth;
                    const vh = window.innerHeight;
                    const left = Math.max(8, r.left - 8);
                    const top = Math.max(8, r.top - 8);
                    const width = Math.min(vw - left - 8, r.width + 16);
                    const height = Math.min(vh - top - 8, r.height + 16);

                    bd.style.display = 'block';
                    bd.style.background = 'transparent';
                    sp.style.display = 'block';
                    sp.style.left = left + 'px';
                    sp.style.top = top + 'px';
                    sp.style.width = width + 'px';
                    sp.style.height = height + 'px';

                    cd.style.display = 'block';
                    cd.style.transform = 'none';
                    const cw = cd.offsetWidth || 380;
                    const ch = cd.offsetHeight || 190;
                    cd.style.left = Math.max(12, Math.min(left + width - cw, vw - cw - 12)) + 'px';
                    cd.style.top = (top + height + 16 + ch < vh ? top + height + 16 : Math.max(12, vh - ch - 20)) + 'px';
                }, 100);
            }

            const btn = document.getElementById('sb-portal-tour-btn');
            if (btn) {
                btn.addEventListener('click', () => {
                    i = 0;
                    place();
                });
            }
            document.getElementById('spt-close').addEventListener('click', close);
            document.getElementById('spt-next').addEventListener('click', () => {
                if (i + 1 >= steps.length) close();
                else {
                    i++;
                    place();
                }
            });
            window.addEventListener('resize', () => {
                if (i >= 0) place();
            });
            document.addEventListener('keydown', (e) => {
                if (i < 0) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowRight') {
                    if (i + 1 >= steps.length) close();
                    else {
                        i++;
                        place();
                    }
                }
            });
        })();
    </script>
</body>

</html>