<?php

namespace Database\Seeders;

use App\Models\ArsipBerkas;
use App\Models\AuditLog;
use App\Models\KlasifikasiDdc;
use App\Models\User;
use App\Services\ArsipService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArsipDummySeeder extends Seeder
{
    public function run(): void
    {
        if (ArsipBerkas::count() > 0) {
            $this->command?->info('Tabel arsip_berkas sudah berisi data. Seeder dummy dilewati.');
            return;
        }

        $ddcMap = KlasifikasiDdc::all()->keyBy('kode_ddc');
        $kepala = User::where('role', 'kepala_perpus')->first() ?? User::first();
        $pustakawan = User::where('role', 'pustakawan')->first() ?? $kepala;

        if ($ddcMap->isEmpty() || ! $kepala) {
            $this->command?->warn('Jalankan DatabaseSeeder (user & DDC) terlebih dahulu.');
            return;
        }

        $dataArsip = [
            ['ddc' => '000', 'tahun' => 2026, 'judul' => 'Perancangan Sistem Berkas Perpustakaan Berbasis Web', 'penulis' => 'Rizki Pratama', 'ringkasan' => 'Implementasi organisasi direktori hierarkis DDC, indeks B-Tree, pencarian Full-Text InnoDB, serta verifikasi checksum SHA-256 pada arsip digital.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '000', 'tahun' => 2026, 'judul' => 'Optimasi Query Pencarian Dokumen dengan Indeks Full-Text', 'penulis' => 'Nadia Putri', 'ringkasan' => 'Analisis perbandingan performa full table scan dan indeks full-text pada MariaDB untuk katalog dokumen perpustakaan kampus.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '000', 'tahun' => 2025, 'judul' => 'Audit Integritas File Digital Menggunakan Algoritma SHA-256', 'penulis' => 'Bagus Santoso', 'ringkasan' => 'Metode sidik jari digital kriptografis untuk mendeteksi manipulasi atau kerusakan byte pada berkas arsip PDF perpustakaan.', 'retensi' => 'aktif', 'simulasi_corrupt' => true],
            ['ddc' => '000', 'tahun' => 2024, 'judul' => 'Modul Praktikum Struktur Data dan Pohon B-Tree', 'penulis' => 'Tim Dosen Informatika', 'ringkasan' => 'Panduan praktikum semester tiga tentang struktur pohon seimbang B-Tree dan B+Tree dalam manajemen indeks sistem berkas.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '000', 'tahun' => 2022, 'judul' => 'Dokumentasi Migrasi Server Lokal Kampus 2022', 'penulis' => 'Divisi TI Kampus', 'ringkasan' => 'Laporan pemindahan arsip komputer dan backup basis data lokal ke penyimpanan terstruktur berbasis tahun.', 'retensi' => 'inaktif', 'simulasi_corrupt' => false],
            ['ddc' => '000', 'tahun' => 2021, 'judul' => 'Katalog Perangkat Lunak Lama Laboratorium Komputer', 'penulis' => 'Lab Komputer', 'ringkasan' => 'Inventarisasi installer dan lisensi lama sistem operasi sebelum pembaruan laboratorium tahun 2024.', 'retensi' => 'musnah', 'simulasi_corrupt' => false],
            ['ddc' => '100', 'tahun' => 2025, 'judul' => 'Etika Informasi dan Tanggung Jawab Digital Mahasiswa', 'penulis' => 'Dewi Anggraini', 'ringkasan' => 'Kajian filsafat informasi terkait privasi data, hak cipta digital, dan pencegahan plagiarisme karya ilmiah.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '100', 'tahun' => 2023, 'judul' => 'Psikologi Belajar di Era Repositori Digital', 'penulis' => 'Hendra Wijaya', 'ringkasan' => 'Pengaruh kemudahan akses jurnal elektronik terhadap literasi membaca dan kemandirian belajar mahasiswa.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '200', 'tahun' => 2026, 'judul' => 'Katalog Koleksi Naskah dan Literatur Keagamaan', 'penulis' => 'Siti Rahmah', 'ringkasan' => 'Daftar klasifikasi dan ringkasan isi koleksi keagamaan untuk mempermudah penelusuran pemustaka.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '200', 'tahun' => 2024, 'judul' => 'Pedoman Pengelolaan Arsip Kajian Sosial Keagamaan', 'penulis' => 'Ahmad Fauzi', 'ringkasan' => 'Standar pencatatan metadata dan pelestarian dokumen ceramah serta prosiding seminar kampus.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '300', 'tahun' => 2026, 'judul' => 'Tata Kelola Arsip Publik dan Transparansi Layanan', 'penulis' => 'Rina Melati', 'ringkasan' => 'Prosedur siklus hidup arsip aktif, inaktif, dan pemusnahan berkas administrasi sesuai prinsip kearsipan.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '300', 'tahun' => 2023, 'judul' => 'Analisis Kebijakan Layanan Perpustakaan Perguruan Tinggi', 'penulis' => 'Doni Saputra', 'ringkasan' => 'Evaluasi SOP peminjaman, pelabelan QR Code, dan pencatatan jejak audit pengunjung ruang arsip.', 'retensi' => 'inaktif', 'simulasi_corrupt' => false],
            ['ddc' => '300', 'tahun' => 2021, 'judul' => 'Berita Acara Pengadaan Buku Tahun Anggaran 2021', 'penulis' => 'Bagian Pengadaan', 'ringkasan' => 'Lampiran transaksi dan daftar faktur pengadaan koleksi cetak yang telah melewati masa retensi.', 'retensi' => 'musnah', 'simulasi_corrupt' => false],
            ['ddc' => '400', 'tahun' => 2025, 'judul' => 'Glosarium Istilah Teknologi Informasi dan Kearsipan', 'penulis' => 'Lestari Wulandari', 'ringkasan' => 'Kamus istilah dwibahasa Indonesia dan Inggris seputar sistem berkas, basis data, dan metadata digital.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '400', 'tahun' => 2022, 'judul' => 'Panduan Penulisan Abstrak Karya Ilmiah Standar', 'penulis' => 'Tim Bahasa UNBARA', 'ringkasan' => 'Tata bahasa baku dan pemilihan kata kunci efektif agar dokumen mudah ditemukan mesin pencari.', 'retensi' => 'inaktif', 'simulasi_corrupt' => false],
            ['ddc' => '500', 'tahun' => 2026, 'judul' => 'Matematika Diskrit dan Teori Graf untuk Jaringan Berkas', 'penulis' => 'Fajar Nugroho', 'ringkasan' => 'Penerapan struktur pohon berakar dan graf asiklik pada rancangan sistem direktori hierarkis modern.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '500', 'tahun' => 2024, 'judul' => 'Statistika Terapan untuk Evaluasi Kunjungan Perpustakaan', 'penulis' => 'Putri Maharani', 'ringkasan' => 'Pengolahan data log pembacaan berkas dan tren akses tahunan menggunakan distribusi frekuensi.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '600', 'tahun' => 2026, 'judul' => 'Panduan Teknis Digitalisasi dan Kompresi Arsip PDF', 'penulis' => 'Arif Kurniawan', 'ringkasan' => 'Standar resolusi pemindaian, ukuran berkas dalam bytes, dan penamaan file deterministik tanpa spasi.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '600', 'tahun' => 2025, 'judul' => 'Implementasi QR Code pada Pelabelan Rak dan Dokumen', 'penulis' => 'Maya Sari', 'ringkasan' => 'Integrasi kode unik otomatis dengan label QR Code berformat SVG untuk mempercepat verifikasi fisik.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '600', 'tahun' => 2022, 'judul' => 'Laporan Pemeliharaan Perangkat Scanner Arsip', 'penulis' => 'Teknisi Lab', 'ringkasan' => 'Catatan servis berkala perangkat pemindai dokumen yang sudah digantikan unit baru.', 'retensi' => 'inaktif', 'simulasi_corrupt' => false],
            ['ddc' => '700', 'tahun' => 2025, 'judul' => 'Dokumentasi Visual Pameran Karya Digital Mahasiswa', 'penulis' => 'UKM Desain', 'ringkasan' => 'Kumpulan poster, tata letak visual, dan katalog desain pameran akhir semester program studi.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '800', 'tahun' => 2024, 'judul' => 'Antologi Esai Literasi Digital Sumatera Selatan', 'penulis' => 'Komunitas Literasi', 'ringkasan' => 'Kumpulan tulisan reflektif mengenai peran perpustakaan daerah dan kampus dalam merawat budaya baca.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '900', 'tahun' => 2025, 'judul' => 'Arsip Sejarah Perkembangan Kota Baturaja', 'penulis' => 'Tim Sejarah Lokal', 'ringkasan' => 'Catatan historis kawasan Sungai Ogan dan dokumentasi perkembangan fasilitas pendidikan di Baturaja.', 'retensi' => 'aktif', 'simulasi_corrupt' => false],
            ['ddc' => '900', 'tahun' => 2023, 'judul' => 'Peta Administrasi dan Direktori Arsip Wilayah OKU', 'penulis' => 'Bima Aditya', 'ringkasan' => 'Inventaris dokumen geografis dan catatan arsip wilayah Kabupaten Ogan Komering Ulu.', 'retensi' => 'inaktif', 'simulasi_corrupt' => false],
        ];

        $sampleIps = ['127.0.0.1', '192.168.1.10', '192.168.1.24', '10.10.2.15'];

        foreach ($dataArsip as $i => $item) {
            $ddc = $ddcMap[$item['ddc']] ?? $ddcMap->first();
            $tahun = $item['tahun'];
            $kodeBerkas = ArsipService::generateKodeBerkas($ddc->kode_ddc, $tahun);
            $slug = Str::slug(Str::limit($item['judul'], 40, ''));
            $namaFileSistem = "{$kodeBerkas}_{$slug}.pdf";
            $namaFileAsli = "{$slug}.pdf";

            $pdfBytes = $this->buatPdfValid(
                $kodeBerkas,
                $item['judul'],
                $item['penulis'],
                $tahun,
                $ddc->kode_ddc,
                $item['ringkasan']
            );

            $checksumAsli = hash('sha256', $pdfBytes);
            $ukuranBytes = strlen($pdfBytes);
            $isMusnah = $item['retensi'] === 'musnah';

            if ($isMusnah) {
                $pathFisik = "musnah/{$tahun}/{$namaFileSistem}";
                Storage::disk('local')->put($pathFisik, $pdfBytes);
            } else {
                $pathFisik = "arsip/{$ddc->kode_ddc}/{$tahun}/{$namaFileSistem}";
                $isiDisimpan = $item['simulasi_corrupt']
                    ? $pdfBytes . "\n% SIMULASI_MODIFIKASI_BYTE\n"
                    : $pdfBytes;
                Storage::disk('public')->put($pathFisik, $isiDisimpan);
            }

            $qrPath = ArsipService::generateQrCode($kodeBerkas);
            $waktuBuat = Carbon::now()->subDays(count($dataArsip) - $i)->setTime(9 + ($i % 7), ($i * 7) % 60, 0);
            $uploader = ($i % 2 === 0) ? $pustakawan : $kepala;

            $arsip = ArsipBerkas::create([
                'kode_berkas' => $kodeBerkas,
                'klasifikasi_ddc_id' => $ddc->id,
                'uploaded_by' => $uploader->id,
                'judul' => $item['judul'],
                'penulis' => $item['penulis'],
                'tahun_terbit' => $tahun,
                'ringkasan_isi' => $item['ringkasan'],
                'nama_file_asli' => $namaFileAsli,
                'nama_file_sistem' => $namaFileSistem,
                'path_fisik' => $pathFisik,
                'ekstensi' => 'pdf',
                'mime_type' => 'application/pdf',
                'ukuran_bytes' => $ukuranBytes,
                'checksum_sha256' => $checksumAsli,
                'status_integritas' => $item['simulasi_corrupt'] ? 'corrupt' : 'valid',
                'terakhir_dicek_at' => $waktuBuat->copy()->addHours(2),
                'status_retensi' => $item['retensi'],
                'tanggal_retensi_berakhir' => Carbon::create($tahun + $ddc->default_retensi_tahun, 12, 31)->toDateString(),
                'tanggal_dimusnahkan' => $isMusnah ? $waktuBuat->copy()->addDays(2) : null,
                'alasan_musnah' => $isMusnah ? 'Masa retensi arsip telah berakhir sesuai jadwal retensi DDC.' : null,
                'qr_path' => $qrPath,
                'created_at' => $waktuBuat,
                'updated_at' => $waktuBuat,
            ]);

            $ip = $sampleIps[$i % count($sampleIps)];

            AuditLog::create([
                'user_id' => $uploader->id,
                'arsip_berkas_id' => $arsip->id,
                'kode_berkas_snapshot' => $kodeBerkas,
                'aksi' => 'CREATE',
                'deskripsi' => "Upload '{$namaFileAsli}' ({$ukuranBytes} B) ke {$pathFisik} | SHA-256: {$checksumAsli}",
                'ip_address' => $ip,
                'user_agent' => 'Seeder/CLI Laravel 11',
                'created_at' => $waktuBuat,
            ]);

            if ($item['simulasi_corrupt']) {
                $hashAktual = hash_file('sha256', Storage::disk('public')->path($pathFisik));
                AuditLog::create([
                    'user_id' => $kepala->id,
                    'arsip_berkas_id' => $arsip->id,
                    'kode_berkas_snapshot' => $kodeBerkas,
                    'aksi' => 'VERIFY',
                    'deskripsi' => "MISMATCH! DB: {$checksumAsli} | Aktual: {$hashAktual} (simulasi demo berkas berubah)",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 Chrome (Windows NT 10.0)',
                    'created_at' => $waktuBuat->copy()->addHours(3),
                ]);
            } elseif ($isMusnah) {
                AuditLog::create([
                    'user_id' => $kepala->id,
                    'arsip_berkas_id' => $arsip->id,
                    'kode_berkas_snapshot' => $kodeBerkas,
                    'aksi' => 'RETENSI',
                    'deskripsi' => "Berkas dimusnahkan & dipindah ke zona privat (storage/app/private/{$pathFisik}).",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 Chrome (Windows NT 10.0)',
                    'created_at' => $waktuBuat->copy()->addDays(2),
                ]);
            } elseif ($i % 3 === 0) {
                AuditLog::create([
                    'user_id' => null,
                    'arsip_berkas_id' => $arsip->id,
                    'kode_berkas_snapshot' => $kodeBerkas,
                    'aksi' => 'READ',
                    'deskripsi' => 'Halaman verifikasi publik diakses (scan QR).',
                    'ip_address' => $sampleIps[($i + 1) % count($sampleIps)],
                    'user_agent' => 'Mozilla/5.0 Android Mobile',
                    'created_at' => $waktuBuat->copy()->addHours(5),
                ]);
            }
        }

        $this->command?->info('Berhasil membuat ' . count($dataArsip) . ' arsip dummy beserta file PDF, QR SVG, dan audit log.');
    }

    private function buatPdfValid(string $kode, string $judul, string $penulis, int $tahun, string $kodeDdc, string $ringkasan): string
    {
        $esc = function (string $text): string {
            $clean = preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? '';
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
        };

        $lines = array_merge(
            [
                'ARSIP PERPUSTAKAAN UNIVERSITAS BATURAJA',
                '------------------------------------------------------------',
                "Kode Berkas : {$kode}",
                "Judul       : {$judul}",
                "Penulis     : {$penulis}",
                "Tahun / DDC : {$tahun} / Kelas {$kodeDdc}",
                '------------------------------------------------------------',
                'Ringkasan Dokumen:',
            ],
            explode("\n", wordwrap($ringkasan, 76, "\n"))
        );

        $streamLines = "BT\n/F1 11 Tf\n50 780 Td\n16 TL\n";
        foreach ($lines as $line) {
            $streamLines .= '(' . $esc($line) . ") Tj T*\n";
        }
        $streamLines .= "ET";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 595 842] /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Length ' . strlen($streamLines) . " >>\nstream\n{$streamLines}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPos}\n%%EOF\n";

        return $pdf;
    }
}
