<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
    /**
     * Isi data beasiswa awal.
     */
    public function run(): void
    {
        $items = [
            [
                'Nama' => 'Kartu Indonesia Pintar Kuliah (KIP-K)',
                'Penyelenggara' => 'Sekolah Tinggi Ilmu Ekonomi',
                'Deskripsi' => 'Bantuan biaya kuliah bagi mahasiswa berprestasi dari keluarga kurang mampu.',
                'Dibuka' => '2026-11-10 00:00:00',
                'Ditutup' => '2026-12-10 23:59:59',
                'JumlahKursi' => 30,
                'SudahMasuk' => 14,
                'status' => 'dibuka',
                'SyaratUtama' => 'Mahasiswa aktif D4 min. semester 3, IPK minimal 3.50, melampirkan transkrip nilai resmi.',
                'Jenjang' => 'D4',
                'Lokasi' => 'Dalam Negeri',
                'MinSemester' => 3,
                'MinIpk' => 3.50,
            ],
            [
                'Nama' => 'Beasiswa Atlet',
                'Penyelenggara' => 'STMIK Kuwera (School of Technopreneur Nusantara / SOTN)',
                'Deskripsi' => 'Beasiswa untuk mahasiswa yang berprestasi di bidang olahraga.',
                'Dibuka' => '2026-11-10 00:00:00',
                'Ditutup' => '2026-12-10 23:59:59',
                'JumlahKursi' => 30,
                'SudahMasuk' => 30,
                'status' => 'dibuka',
                'SyaratUtama' => 'Mahasiswa aktif S1 min. semester 3, IPK minimal 3.50, melampirkan transkrip nilai resmi.',
                'Jenjang' => 'S1',
                'Lokasi' => 'Dalam Negeri',
                'MinSemester' => 3,
                'MinIpk' => 3.50,
            ],
            [
                'Nama' => 'Kartu Indonesia Pintar Kuliah (KIP-K)',
                'Penyelenggara' => 'Sekolah Tinggi Ilmu Ekonomi',
                'Deskripsi' => 'Bantuan biaya kuliah bagi mahasiswa berprestasi dari keluarga kurang mampu.',
                'Dibuka' => '2026-09-10 00:00:00',
                'Ditutup' => '2026-11-10 23:59:59',
                'JumlahKursi' => 30,
                'SudahMasuk' => 14,
                'status' => 'ditutup',
                'SyaratUtama' => 'Mahasiswa aktif D4 min. semester 3, IPK minimal 3.50, melampirkan transkrip nilai resmi.',
                'Jenjang' => 'D4',
                'Lokasi' => 'Dalam Negeri',
                'MinSemester' => 3,
                'MinIpk' => 3.50,
            ],
            [
                'Nama' => 'Kartu Indonesia Pintar Kuliah (KIP-K)',
                'Penyelenggara' => 'Sekolah Tinggi Ilmu Ekonomi',
                'Deskripsi' => 'Bantuan biaya kuliah bagi mahasiswa berprestasi dari keluarga kurang mampu.',
                'Dibuka' => '2026-12-10 00:00:00',
                'Ditutup' => '2027-01-10 23:59:59',
                'JumlahKursi' => 30,
                'SudahMasuk' => 0,
                'status' => 'dibuka',
                'SyaratUtama' => 'Mahasiswa aktif D4 min. semester 3, IPK minimal 3.50, melampirkan transkrip nilai resmi.',
                'Jenjang' => 'D4',
                'Lokasi' => 'Dalam Negeri',
                'MinSemester' => 3,
                'MinIpk' => 3.50,
            ],
        ];

        foreach ($items as $item) {
            Beasiswa::updateOrCreate(
                [
                    'Nama' => $item['Nama'],
                    'Dibuka' => $item['Dibuka'],
                ],
                $item
            );
        }
    }
}
