<?php

use App\Models\ArsipBerkas;
use App\Models\AuditLog;
use App\Models\KlasifikasiDdc;
use App\Services\ArsipService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    $ddcId = $request->query('ddc');
    $tahun = $request->query('tahun');

    $query = ArsipBerkas::with('klasifikasiDdc')
        ->whereIn('status_retensi', ['aktif', 'inaktif']);

    if ($q !== '') {
        if (mb_strlen($q) >= 3) {
            $query->whereFullText(['judul', 'ringkasan_isi'], $q);
        } else {
            $query->where('judul', 'like', "%{$q}%");
        }
    }

    if (! empty($ddcId)) {
        $query->where('klasifikasi_ddc_id', $ddcId);
    }

    if (! empty($tahun)) {
        $query->where('tahun_terbit', (int) $tahun);
    }

    $arsipList = $query->orderByDesc('tahun_terbit')->orderBy('judul')->paginate(12)->withQueryString();
    $kelasDdc = KlasifikasiDdc::orderBy('kode_ddc')->get();
    $daftarTahun = ArsipBerkas::whereIn('status_retensi', ['aktif', 'inaktif'])
        ->distinct()
        ->orderByDesc('tahun_terbit')
        ->pluck('tahun_terbit');

    $statistik = [
        'total' => ArsipBerkas::whereIn('status_retensi', ['aktif', 'inaktif'])->count(),
        'valid' => ArsipBerkas::whereIn('status_retensi', ['aktif', 'inaktif'])->where('status_integritas', 'valid')->count(),
        'ddc' => KlasifikasiDdc::count(),
    ];

    return view('arsip.portal', compact('arsipList', 'kelasDdc', 'daftarTahun', 'statistik', 'q', 'ddcId', 'tahun'));
})->name('arsip.portal');

Route::get('/verifikasi/{kode_berkas}', function (string $kode_berkas) {
    $arsip = ArsipBerkas::with(['klasifikasiDdc', 'uploader'])
        ->where('kode_berkas', $kode_berkas)
        ->firstOrFail();

    ArsipService::log($arsip, $arsip->kode_berkas, 'READ', 'Halaman verifikasi publik diakses (scan QR).');

    return view('arsip.verifikasi', compact('arsip'));
})->name('arsip.verifikasi');

Route::get('/cetak-qr/{kode_berkas}', function (string $kode_berkas) {
    $arsip = ArsipBerkas::with('klasifikasiDdc')
        ->where('kode_berkas', $kode_berkas)
        ->firstOrFail();

    return view('arsip.cetak-qr', compact('arsip'));
})->name('arsip.cetak-qr');

Route::get('/unduh/{kode_berkas}', function (string $kode_berkas) {
    $arsip = ArsipBerkas::where('kode_berkas', $kode_berkas)->firstOrFail();

    abort_if($arsip->status_retensi === 'musnah', 403, 'Berkas telah dimusnahkan dan dikunci.');

    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = Storage::disk('public');

    abort_unless($disk->exists($arsip->path_fisik), 404, 'File fisik tidak ditemukan.');

    ArsipService::log($arsip, $arsip->kode_berkas, 'READ', "Mengunduh berkas '{$arsip->nama_file_asli}'.");

    return $disk->download($arsip->path_fisik, $arsip->nama_file_asli);
})->name('arsip.unduh');

Route::get('/laporan/arsip', function () {
    if (! Auth::check()) {
        return redirect('/admin/login');
    }

    $arsipList = ArsipBerkas::with('klasifikasiDdc')
        ->orderBy('klasifikasi_ddc_id')
        ->orderByDesc('tahun_terbit')
        ->get();

    $totalBytes = (int) $arsipList->sum('ukuran_bytes');

    return view('arsip.laporan-arsip', compact('arsipList', 'totalBytes'));
})->name('arsip.laporan');

Route::get('/laporan/audit', function () {
    if (! Auth::check()) {
        return redirect('/admin/login');
    }

    $logs = AuditLog::with('user')
        ->latest('created_at')
        ->limit(300)
        ->get();

    return view('arsip.laporan-audit', compact('logs'));
})->name('arsip.laporan-audit');
