<div style="text-align:center; padding:1rem;">
    @if ($arsip->qr_path)
    <img src="{{ asset('storage/' . $arsip->qr_path) }}" alt="QR {{ $arsip->kode_berkas }}" style="width:220px; height:220px; margin:0 auto 1rem;" />
    @endif
    <p style="font-weight:bold; font-size:1.1rem;">{{ $arsip->kode_berkas }}</p>
    <p style="font-size:0.875rem; color:#666; margin-bottom:1rem;">{{ $arsip->judul }}</p>
    <div style="display:flex; gap:0.5rem; justify-content:center;">
        <a href="{{ route('arsip.cetak-qr', $arsip->kode_berkas) }}" target="_blank" style="padding:0.5rem 1rem; background:#f59e0b; color:#fff; border-radius:0.5rem; text-decoration:none; font-size:0.875rem;">
            Cetak Label
        </a>
        <a href="{{ route('arsip.verifikasi', $arsip->kode_berkas) }}" target="_blank" style="padding:0.5rem 1rem; background:#0ea5e9; color:#fff; border-radius:0.5rem; text-decoration:none; font-size:0.875rem;">
            Buka Verifikasi
        </a>
    </div>
</div>