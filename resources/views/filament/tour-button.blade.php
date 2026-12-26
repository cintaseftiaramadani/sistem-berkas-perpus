<button
    type="button"
    id="sb-tour-trigger"
    onclick="window.sbStartTour ? window.sbStartTour(0) : alert('File tour-guide.blade.php belum terpasang di BODY_END.')"
    title="Buka Panduan Fitur & Peta Sistem Berkas"
    style="
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        margin-right: 12px;
        border-radius: 10px;
        border: 1px solid #818cf8;
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.2px;
        cursor: pointer;
        line-height: 1.2;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.45);
        transition: transform 0.15s ease, filter 0.15s ease;
    "
    onmouseover="this.style.filter='brightness(1.1)'; this.style.transform='translateY(-1px)';"
    onmouseout="this.style.filter='none'; this.style.transform='none';">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
    </svg>
    <span>Panduan Fitur</span>
</button>