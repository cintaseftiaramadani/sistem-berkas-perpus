# Sistem Pemberkasan Perpustakaan (Tugas Akhir Sistem Berkas)

Aplikasi pengarsipan dan pemberkasan perpustakaan berbasis **Laravel 11**, **FilamentPHP v3.2**, **MySQL/MariaDB**, dan **simplesoftwareio/simple-qrcode** untuk Mata Kuliah Sistem Berkas — Program Studi Informatika, Universitas Baturaja.

## Konsep Teori Sistem Berkas yang Diimplementasikan
1. **Organisasi Direktori Hierarkis:** Penyimpanan file fisik terstruktur otomatis pada `storage/app/public/arsip/{kode_ddc}/{tahun}/` serta isolasi berkas musnah ke `storage/app/private/musnah/{tahun}/`.
2. **Indexing & Pencarian Cepat:** Indeks **B-Tree** (`kode_berkas`, `judul`, `penulis`, `tahun_terbit`, composite `status_retensi + tahun_terbit`) dan **Full-Text Index** (`judul`, `ringkasan_isi`), lengkap dengan halaman live **Uji Indeks (`EXPLAIN`)**.
3. **Integritas Berkas (Checksum SHA-256):** Ekstraksi otomatis ukuran file (`bytes`), ekstensi, MIME type, dan hash SHA-256 saat unggah, plus verifikasi satuan/massal.
4. **Siklus Retensi Arsip:** Klasifikasi `Aktif`, `Inaktif`, dan `Musnah` (khusus Kepala Perpustakaan).
5. **Pelabelan QR Code & Audit Trail I/O:** Kode unik `ARC-{DDC}-{TAHUN}-{URUT}`, label QR SVG siap cetak, halaman verifikasi publik `/verifikasi/{kode}`, dan log *append-only* (`CREATE`, `READ`, `UPDATE`, `DELETE`, `VERIFY`, `RETENSI`) beserta IP address.

## Cara Menjalankan di Lokal (XAMPP)
1. Aktifkan Apache & MySQL di XAMPP, buat database kosong `db_sistem_berkas`.
2. Konfigurasi `.env` (`DB_DATABASE=db_sistem_berkas`).
3. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   php artisan serve