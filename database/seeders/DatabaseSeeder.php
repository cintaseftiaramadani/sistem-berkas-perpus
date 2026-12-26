<?php

namespace Database\Seeders;

use App\Models\KlasifikasiDdc;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kepala@perpus.test'],
            [
                'name' => 'Kepala Perpustakaan',
                'password' => Hash::make('password123'),
                'role' => 'kepala_perpus',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pustakawan@perpus.test'],
            [
                'name' => 'Pustakawan',
                'password' => Hash::make('password123'),
                'role' => 'pustakawan',
            ]
        );

        $kelasDdc = [
            ['kode_ddc' => '000', 'nama_kelas' => 'Ilmu Komputer, Informasi & Karya Umum', 'default_retensi_tahun' => 5],
            ['kode_ddc' => '100', 'nama_kelas' => 'Filsafat & Psikologi', 'default_retensi_tahun' => 7],
            ['kode_ddc' => '200', 'nama_kelas' => 'Agama', 'default_retensi_tahun' => 10],
            ['kode_ddc' => '300', 'nama_kelas' => 'Ilmu Sosial', 'default_retensi_tahun' => 5],
            ['kode_ddc' => '400', 'nama_kelas' => 'Bahasa', 'default_retensi_tahun' => 7],
            ['kode_ddc' => '500', 'nama_kelas' => 'Sains & Matematika', 'default_retensi_tahun' => 7],
            ['kode_ddc' => '600', 'nama_kelas' => 'Teknologi & Ilmu Terapan', 'default_retensi_tahun' => 5],
            ['kode_ddc' => '700', 'nama_kelas' => 'Kesenian & Rekreasi', 'default_retensi_tahun' => 7],
            ['kode_ddc' => '800', 'nama_kelas' => 'Sastra', 'default_retensi_tahun' => 10],
            ['kode_ddc' => '900', 'nama_kelas' => 'Sejarah & Geografi', 'default_retensi_tahun' => 10],
        ];

        foreach ($kelasDdc as $item) {
            KlasifikasiDdc::updateOrCreate(['kode_ddc' => $item['kode_ddc']], $item);
        }

        $this->call(ArsipDummySeeder::class);
    }
}
