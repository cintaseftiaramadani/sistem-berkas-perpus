@if (\Illuminate\Support\Facades\Auth::check())
@php
$tourSteps = [
[
'url' => \Filament\Pages\Dashboard::getUrl(),
'selector' => null,
'tag' => 'Pengantar',
'title' => 'Selamat Datang di Sistem Pemberkasan Perpustakaan',
'body' => 'Aplikasi ini bukan sekadar CRUD, melainkan implementasi langsung <strong>5 konsep teori Sistem Berkas</strong>: Direktori Hierarkis DDC/Tahun, B-Tree &amp; Full-Text Index, Checksum SHA-256, Siklus Retensi, serta QR Code &amp; Audit Trail I/O.',
],
[
'url' => \Filament\Pages\Dashboard::getUrl(),
'selector' => '.fi-sidebar',
'tag' => 'Peta Menu',
'title' => 'Navigasi 3 Kelompok Utama',
'body' => 'Sidebar dibagi rapi menjadi <strong>Manajemen Arsip</strong> (kelola dokumen, DDC &amp; portal publik), <strong>Alat Sistem Berkas</strong> (explorer folder fisik &amp; uji indeks EXPLAIN), serta <strong>Log &amp; Laporan</strong> (audit trail I/O).',
],
[
'url' => \Filament\Pages\Dashboard::getUrl(),
'selector' => 'main',
'tag' => 'Dashboard',
'title' => 'Ringkasan Kapasitas, Retensi &amp; Log Terbaru',
'body' => 'Menampilkan total ukuran fisik (MB/KB), distribusi status retensi (<strong>Aktif / Inaktif / Musnah</strong>), jumlah berkas <strong>Corrupt</strong>, grafik per kelas DDC, dan 8 aktivitas I/O terbaru secara langsung.',
],
[
'url' => \App\Filament\Resources\ArsipBerkasResource::getUrl('index'),
'selector' => 'table',
'tag' => 'Teori 1 · Checksum &amp; Retensi',
'title' => 'Arsip Berkas, SHA-256, QR &amp; Pemusnahan',
'body' => 'Setiap unggahan otomatis disimpan ke folder <code>arsip/{DDC}/{Tahun}/</code>, dihitung ukuran <em>bytes</em> &amp; hash <strong>SHA-256</strong>, dan dibuatkan QR SVG. Coba tombol <strong>Cek Hash</strong>, <strong>QR</strong>, <strong>Cek Integritas Massal</strong> (ada 1 berkas simulasi <em>corrupt</em>), dan <strong>Cetak Rekap Arsip</strong>.',
],
[
'url' => \App\Filament\Resources\KlasifikasiDdcResource::getUrl('index'),
'selector' => 'table',
'tag' => 'Teori 2 · Klasifikasi',
'title' => 'Master Klasifikasi DDC &amp; Masa Retensi',
'body' => 'Kode 3 digit DDC (<code>000</code>–<code>900</code>) otomatis menjadi nama sub-direktori penyimpanan fisik sekaligus menentukan <strong>masa simpan default</strong> (tahun) untuk jadwal retensi arsip.',
],
[
'url' => \App\Filament\Pages\ExplorerDirektori::getUrl(),
'selector' => '.sb-box',
'tag' => 'Teori 3 · Hierarki Disk',
'title' => 'Explorer Direktori Fisik (Disk Asli Server)',
'body' => 'Membaca langsung isi folder <code>storage/app/public/arsip/{DDC}/{Tahun}/</code> dan zona isolasi privat <code>storage/app/private/musnah/{Tahun}/</code> (tidak bisa diakses publik) tanpa perlu membuka Windows Explorer.',
],
[
'url' => \App\Filament\Pages\UjiIndeks::getUrl(),
'selector' => '.ix-box',
'tag' => 'Teori 4 · Indexing',
'title' => 'Pembuktian B-Tree &amp; Full-Text Index (EXPLAIN)',
'body' => 'Jalankan query <code>EXPLAIN</code> langsung ke MariaDB untuk membuktikan pemakaian <strong>Unique B-Tree</strong>, <strong>Composite B-Tree</strong>, <strong>Single B-Tree</strong>, dan <strong>Full-Text Index</strong> lengkap dengan daftar <code>SHOW INDEX</code>.',
],
[
'url' => \App\Filament\Resources\AuditLogResource::getUrl('index'),
'selector' => 'table',
'tag' => 'Teori 5 · Audit Trail',
'title' => 'Jejak Audit I/O Bersifat Append-Only',
'body' => 'Setiap operasi <code>CREATE</code>, <code>READ</code>, <code>UPDATE</code>, <code>DELETE</code>, <code>VERIFY</code>, dan <code>RETENSI</code> terekam bersama waktu, akun, dan <strong>IP Address</strong>. Log dikunci agar tidak bisa diedit maupun dihapus.',
],
[
'url' => \Filament\Pages\Dashboard::getUrl(),
'selector' => '#sb-tour-trigger',
'tag' => 'Selesai',
'title' => 'Peta Fitur Bisa Diputar Ulang Kapan Saja',
'body' => 'Tur selesai! Klik tombol <strong>Panduan Fitur</strong> ini kapan pun ingin menjelaskan ulang alur proyek. Jangan lupa buka juga <strong>Portal Katalog Publik</strong> (<code>/</code>) dari sidebar untuk melihat pencarian publik &amp; verifikasi QR.',
],
];
@endphp

<style>
    #sb-tour-backdrop {
        position: fixed;
        inset: 0;
        z-index: 99997;
        background: rgba(15, 23, 42, 0.72);
        display: none;
    }

    #sb-tour-spotlight {
        position: fixed;
        z-index: 99998;
        border-radius: 12px;
        pointer-events: none;
        box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.72), 0 0 0 3px #6366f1;
        transition: top 0.28s ease, left 0.28s ease, width 0.28s ease, height 0.28s ease;
        display: none;
    }

    #sb-tour-card {
        position: fixed;
        z-index: 99999;
        width: min(410px, calc(100vw - 24px));
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
        font-family: system-ui, -apple-system, sans-serif;
        display: none;
        transition: top 0.25s ease, left 0.25s ease;
    }

    .dark #sb-tour-card {
        background: #0f172a;
        color: #f8fafc;
        border-color: #334155;
    }

    .sb-tour-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .sb-tour-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e0e7ff;
        color: #3730a3;
    }

    .dark .sb-tour-badge {
        background: rgba(99, 102, 241, 0.25);
        color: #c7d2fe;
    }

    .sb-tour-close {
        background: transparent;
        border: none;
        color: #64748b;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 6px;
    }

    .sb-tour-close:hover {
        background: rgba(100, 116, 139, 0.15);
        color: #0f172a;
    }

    .dark .sb-tour-close:hover {
        color: #ffffff;
    }

    #sb-tour-title {
        margin: 0 0 8px;
        font-size: 16px;
        font-weight: 800;
        line-height: 1.3;
    }

    #sb-tour-body {
        margin: 0 0 14px;
        font-size: 13.5px;
        line-height: 1.55;
        color: #334155;
    }

    .dark #sb-tour-body {
        color: #cbd5e1;
    }

    #sb-tour-body code {
        font-family: ui-monospace, SFMono-Regular, monospace;
        font-size: 12px;
        background: #f1f5f9;
        padding: 1px 5px;
        border-radius: 4px;
        color: #1e1b4b;
    }

    .dark #sb-tour-body code {
        background: #1e293b;
        color: #e0e7ff;
    }

    .sb-tour-progress-track {
        height: 5px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 10px;
    }

    .dark .sb-tour-progress-track {
        background: #1e293b;
    }

    #sb-tour-progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, #4338ca, #6366f1);
        transition: width 0.25s ease;
    }

    #sb-tour-dots {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .sb-tour-dot {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .dark .sb-tour-dot {
        background: #1e293b;
        border-color: #334155;
        color: #cbd5e1;
    }

    .sb-tour-dot.active {
        background: #4338ca;
        border-color: #4338ca;
        color: #ffffff;
    }

    .sb-tour-dot.done {
        background: #e0e7ff;
        border-color: #a5b4fc;
        color: #3730a3;
    }

    .sb-tour-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .sb-tour-meta {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .sb-tour-actions {
        display: flex;
        gap: 8px;
    }

    .sb-tour-btn {
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .sb-tour-btn-ghost {
        background: transparent;
        border-color: #cbd5e1;
        color: #334155;
    }

    .dark .sb-tour-btn-ghost {
        border-color: #334155;
        color: #e2e8f0;
    }

    .sb-tour-btn-primary {
        background: #4338ca;
        color: #ffffff;
    }

    .sb-tour-btn-primary:hover {
        background: #3730a3;
    }
</style>

<div id="sb-tour-backdrop"></div>
<div id="sb-tour-spotlight"></div>
<div id="sb-tour-card" role="dialog" aria-modal="true" aria-labelledby="sb-tour-title">
    <div class="sb-tour-top">
        <span class="sb-tour-badge" id="sb-tour-tag">Panduan</span>
        <button type="button" class="sb-tour-close" id="sb-tour-close" aria-label="Tutup panduan">&times;</button>
    </div>
    <h3 id="sb-tour-title"></h3>
    <div id="sb-tour-body"></div>
    <div class="sb-tour-progress-track">
        <div id="sb-tour-progress-fill"></div>
    </div>
    <div id="sb-tour-dots" aria-label="Peta langkah panduan"></div>
    <div class="sb-tour-footer">
        <span class="sb-tour-meta" id="sb-tour-counter"></span>
        <div class="sb-tour-actions">
            <button type="button" class="sb-tour-btn sb-tour-btn-ghost" id="sb-tour-prev">Kembali</button>
            <button type="button" class="sb-tour-btn sb-tour-btn-primary" id="sb-tour-next">Lanjut</button>
        </div>
    </div>
</div>

<script>
    (function() {
        const STEPS = @json($tourSteps);
        const KEY_STEP = 'sb_perpus_tour_step_v1';
        const KEY_DONE = 'sb_perpus_tour_done_v1';

        const backdrop = document.getElementById('sb-tour-backdrop');
        const spotlight = document.getElementById('sb-tour-spotlight');
        const card = document.getElementById('sb-tour-card');
        const tagEl = document.getElementById('sb-tour-tag');
        const titleEl = document.getElementById('sb-tour-title');
        const bodyEl = document.getElementById('sb-tour-body');
        const fillEl = document.getElementById('sb-tour-progress-fill');
        const dotsEl = document.getElementById('sb-tour-dots');
        const counterEl = document.getElementById('sb-tour-counter');
        const prevBtn = document.getElementById('sb-tour-prev');
        const nextBtn = document.getElementById('sb-tour-next');
        const closeBtn = document.getElementById('sb-tour-close');

        let currentIndex = -1;
        let activeTarget = null;

        function normPath(url) {
            try {
                const p = new URL(url, window.location.origin).pathname;
                return p.length > 1 ? p.replace(/\/+$/, '') : p;
            } catch (e) {
                return url;
            }
        }

        function hideTour(markDone) {
            backdrop.style.display = 'none';
            spotlight.style.display = 'none';
            card.style.display = 'none';
            currentIndex = -1;
            activeTarget = null;
            localStorage.removeItem(KEY_STEP);
            if (markDone) {
                localStorage.setItem(KEY_DONE, '1');
            }
        }

        function renderDots(index) {
            dotsEl.innerHTML = '';
            STEPS.forEach((s, i) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'sb-tour-dot' + (i === index ? ' active' : (i < index ? ' done' : ''));
                btn.textContent = String(i + 1);
                btn.title = (i + 1) + '. ' + s.title;
                btn.onclick = () => goToStep(i);
                dotsEl.appendChild(btn);
            });
        }

        function centerCard() {
            backdrop.style.display = 'block';
            backdrop.style.background = 'rgba(15, 23, 42, 0.72)';
            spotlight.style.display = 'none';
            card.style.display = 'block';
            card.style.transform = 'translate(-50%, -50%)';
            card.style.left = '50%';
            card.style.top = '50%';
        }

        function positionWithTarget(el) {
            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const r = el.getBoundingClientRect();
            const pad = 8;

            const left = Math.max(8, r.left - pad);
            const top = Math.max(8, r.top - pad);
            const width = Math.min(vw - left - 8, r.width + pad * 2);
            const height = Math.min(vh - top - 8, r.height + pad * 2);

            if (width < 24 || height < 24) {
                centerCard();
                return;
            }

            backdrop.style.display = 'block';
            backdrop.style.background = 'transparent';
            spotlight.style.display = 'block';
            spotlight.style.left = left + 'px';
            spotlight.style.top = top + 'px';
            spotlight.style.width = width + 'px';
            spotlight.style.height = height + 'px';

            card.style.display = 'block';
            card.style.transform = 'none';

            const cardW = card.offsetWidth || 400;
            const cardH = card.offsetHeight || 240;
            const isHuge = width > vw * 0.6 && height > vh * 0.5;

            let cLeft = 20;
            let cTop = 20;

            if (isHuge) {
                cLeft = Math.max(12, vw - cardW - 24);
                cTop = Math.max(12, vh - cardH - 24);
            } else if (left + width + 18 + cardW <= vw - 12) {
                cLeft = left + width + 18;
                cTop = Math.min(Math.max(16, top), vh - cardH - 16);
            } else if (top + height + 16 + cardH <= vh - 12) {
                cLeft = Math.min(Math.max(12, left + width - cardW), vw - cardW - 12);
                cTop = top + height + 16;
            } else if (top - 16 - cardH >= 12) {
                cLeft = Math.min(Math.max(12, left), vw - cardW - 12);
                cTop = top - 16 - cardH;
            } else {
                cLeft = Math.max(12, (vw - cardW) / 2);
                cTop = Math.max(12, vh - cardH - 20);
            }

            card.style.left = cLeft + 'px';
            card.style.top = cTop + 'px';
        }

        function showStep(index) {
            if (index < 0 || index >= STEPS.length) {
                hideTour(true);
                return;
            }

            const step = STEPS[index];
            currentIndex = index;
            tagEl.innerHTML = step.tag;
            titleEl.innerHTML = step.title;
            bodyEl.innerHTML = step.body;
            counterEl.textContent = 'Langkah ' + (index + 1) + ' dari ' + STEPS.length;
            fillEl.style.width = Math.round(((index + 1) / STEPS.length) * 100) + '%';
            renderDots(index);

            prevBtn.style.display = index === 0 ? 'none' : 'inline-flex';
            nextBtn.textContent = index === STEPS.length - 1 ? 'Selesai' : (index === 0 ? 'Mulai Tur' : 'Lanjut');

            activeTarget = step.selector ? document.querySelector(step.selector) : null;

            if (activeTarget) {
                const rect = activeTarget.getBoundingClientRect();
                const isVisible = rect.width > 0 && rect.height > 0 && getComputedStyle(activeTarget).display !== 'none';
                if (isVisible) {
                    activeTarget.scrollIntoView({
                        behavior: 'auto',
                        block: rect.height < window.innerHeight * 0.8 ? 'center' : 'start',
                    });
                    card.style.display = 'block';
                    setTimeout(() => positionWithTarget(activeTarget), 90);
                    return;
                }
            }

            activeTarget = null;
            centerCard();
        }

        function goToStep(index) {
            if (index < 0) return;
            if (index >= STEPS.length) {
                hideTour(true);
                return;
            }

            const targetUrl = STEPS[index].url;
            if (normPath(targetUrl) !== normPath(window.location.href)) {
                localStorage.setItem(KEY_STEP, String(index));
                window.location.href = targetUrl;
                return;
            }

            localStorage.setItem(KEY_STEP, String(index));
            showStep(index);
        }

        window.sbStartTour = function(startIndex) {
            const idx = typeof startIndex === 'number' ? startIndex : 0;
            goToStep(idx);
        };

        prevBtn.addEventListener('click', () => goToStep(currentIndex - 1));
        nextBtn.addEventListener('click', () => goToStep(currentIndex + 1));
        closeBtn.addEventListener('click', () => hideTour(true));

        window.addEventListener('resize', () => {
            if (currentIndex >= 0) {
                if (activeTarget) positionWithTarget(activeTarget);
                else centerCard();
            }
        });

        window.addEventListener('scroll', () => {
            if (currentIndex >= 0 && activeTarget) {
                positionWithTarget(activeTarget);
            }
        }, {
            passive: true
        });

        document.addEventListener('keydown', (e) => {
            if (currentIndex < 0) return;
            const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
            if (tag === 'input' || tag === 'textarea' || tag === 'select') return;
            if (e.key === 'Escape') hideTour(true);
            if (e.key === 'ArrowRight') goToStep(currentIndex + 1);
            if (e.key === 'ArrowLeft' && currentIndex > 0) goToStep(currentIndex - 1);
        });

        function init() {
            const savedStep = localStorage.getItem(KEY_STEP);
            if (savedStep !== null) {
                const idx = parseInt(savedStep, 10);
                if (!isNaN(idx) && idx >= 0 && idx < STEPS.length) {
                    if (normPath(STEPS[idx].url) === normPath(window.location.href)) {
                        setTimeout(() => showStep(idx), 300);
                        return;
                    }
                }
                localStorage.removeItem(KEY_STEP);
            }

            const isDashboard = normPath(window.location.href) === normPath(STEPS[0].url);
            if (isDashboard && !localStorage.getItem(KEY_DONE)) {
                setTimeout(() => goToStep(0), 500);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
</script>
@endif