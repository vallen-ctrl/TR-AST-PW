<?php

namespace Database\Seeders;

use Faker\Factory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class BeasiswaSeeder extends Seeder
{
    private Generator $faker;

    private array $sudahDiterima = [];

    private const UNIVERSITAS = [
        ['Universitas Kristen Satya Wacana', 'Jl. Diponegoro No. 52-60, Salatiga, Jawa Tengah 50711'],
        ['Universitas Diponegoro', 'Jl. Prof. Soedarto, Tembalang, Semarang, Jawa Tengah 50275'],
        ['Universitas Sebelas Maret', 'Jl. Ir. Sutami No. 36 A, Kentingan, Jebres, Surakarta, Jawa Tengah 57126'],
        ['Universitas Negeri Semarang', 'Kampus Sekaran, Gunungpati, Semarang, Jawa Tengah 50229'],
        ['Universitas Muhammadiyah Surakarta', 'Jl. A. Yani, Pabelan, Kartasura, Sukoharjo, Jawa Tengah 57162'],
        ['Universitas Gadjah Mada', 'Bulaksumur, Caturtunggal, Depok, Sleman, DI Yogyakarta 55281'],
        ['Institut Teknologi Bandung', 'Jl. Ganesha No. 10, Bandung, Jawa Barat 40132'],
        ['Universitas Airlangga', 'Jl. Airlangga No. 4-6, Surabaya, Jawa Timur 60286'],
        ['Institut Teknologi Sepuluh Nopember', 'Kampus ITS Sukolilo, Surabaya, Jawa Timur 60111'],
        ['Universitas Brawijaya', 'Jl. Veteran, Ketawanggede, Lowokwaru, Malang, Jawa Timur 65145'],
        ['Universitas Padjadjaran', 'Jl. Raya Bandung-Sumedang Km. 21, Jatinangor, Sumedang, Jawa Barat 45363'],
    ];

    public function run(): void
    {
        $this->faker = Factory::create('id_ID');
        $this->faker->seed(2026);

        $mahasiswa = $this->buatProfilMahasiswa();

        Schema::disableForeignKeyConstraints();
        DB::table('memiliki')->truncate();
        DB::table('periods')->truncate();
        DB::table('beasiswa')->truncate();
        Schema::enableForeignKeyConstraints();

        $this->sudahDiterima = [];
        $sekarang = Carbon::now();
        $hariIni = Carbon::today();
        $ringkasan = [];

        DB::transaction(function () use ($mahasiswa, $sekarang, $hariIni, &$ringkasan) {
            foreach ($this->daftarBeasiswa() as $b) {
                $idBeasiswa = DB::table('beasiswa')->insertGetId($b['data']);

                // Periode WAJIB berurutan dari yang paling lama (aturan "sudah diterima").
                foreach ($b['periode'] as $p) {
                    $dibuka = $hariIni->copy()->addDays($p['buka'])->setTime(8, 0, 0);
                    $ditutup = $hariIni->copy()->addDays($p['tutup'])->setTime(23, 59, 59);

                    $status = ($p['tutup_manual'] ?? false) || $ditutup->lessThan($sekarang)
                        ? 'ditutup'
                        : 'dibuka';

                    $batas = $ditutup->lessThan($sekarang) ? $ditutup : $sekarang;

                    $pelamar = $this->pilihPelamar(
                        $mahasiswa, $b['data'], $idBeasiswa,
                        $dibuka, $batas, $p['pendaftar'], $p['diproses']
                    );

                    $idPeriod = DB::table('periods')->insertGetId([
                        'id_beasiswa' => $idBeasiswa,
                        'Nama'        => $p['Nama'],
                        'Dibuka'      => $dibuka->format('Y-m-d H:i:s'),
                        'Ditutup'     => $ditutup->format('Y-m-d H:i:s'),
                        'status'      => $status,
                        'JumlahKursi' => $p['kuota'],
                        'SudahMasuk'  => count($pelamar), 
                    ]);

                    $rows = [];
                    foreach ($pelamar as $x) {
                        $m = $x['m'];
                        $rows[] = [
                            'id_user'        => $m['id'],
                            'id_beasiswa'    => $idBeasiswa,
                            'id_period'      => $idPeriod,
                            'NamaUniversitas' => $m['univ'],
                            'Semester'       => $x['semester'],
                            'AlamatUniv'     => $m['alamat'],
                            'UploadFilePath' => 'pendaftaran/' . $x['tanggal']->format('Y/m') . '/'
                                . md5($m['id'] . '-' . $idPeriod) . '.pdf',
                            'NamaFile'       => 'Berkas_' . Str::slug($m['nama'], '_') . '.pdf',
                            'TanggalDaftar'  => $x['tanggal']->format('Y-m-d H:i:s'),
                            'StatusDiterima' => $x['status'],
                            'ipk'            => $x['ipk'],
                        ];
                    }
                    foreach (array_chunk($rows, 100) as $chunk) {
                        DB::table('memiliki')->insert($chunk);
                    }

                    $hitung = array_count_values(array_column($pelamar, 'status'));
                    $ringkasan[] = [
                        $b['data']['Nama'],
                        $p['Nama'],
                        $status,
                        $p['kuota'],
                        count($pelamar),
                        $hitung['diterima'] ?? 0,
                        $hitung['ditolak'] ?? 0,
                        $hitung['menunggu'] ?? 0,
                    ];
                }
            }
        });

        $this->command?->table(
            ['Beasiswa', 'Periode', 'Status', 'Kuota', 'Daftar', 'Diterima', 'Ditolak', 'Menunggu'],
            $ringkasan
        );
    }

    private function buatProfilMahasiswa(): array
    {
        $users = DB::table('users')
            ->where('role', 'user')
            ->where('email', 'like', 'mhs%@example.com')
            ->orderBy('id')
            ->get(['id', 'name']);

        if ($users->isEmpty()) {
            throw new RuntimeException('Tidak ada user mahasiswa. Jalankan UserSeeder dulu.');
        }

        $profil = [];
        foreach ($users as $u) {
            [$univ, $alamat] = $this->faker->randomElement(self::UNIVERSITAS);
            $ipk = ($this->faker->randomFloat(2, 2.8, 4.0) + $this->faker->randomFloat(2, 2.8, 4.0)) / 2;

            $profil[] = [
                'id'       => $u->id,
                'nama'     => $u->name,
                'univ'     => $univ,
                'alamat'   => $alamat,
                'semester' => $this->faker->numberBetween(2, 7),
                'ipk'      => round($ipk, 2),
            ];
        }

        return $profil;
    }

    private function pilihPelamar(
        array $mahasiswa, array $beasiswa, int $idBeasiswa,
        Carbon $dibuka, Carbon $batas, int $jumlah, float $diproses
    ): array {
        if ($jumlah === 0 || $dibuka->greaterThan(Carbon::now())) {
            return [];
        }

        $selisihSemester = (int) round($dibuka->diffInDays(Carbon::now(), true) / 182);

        $layak = [];
        $takLayak = [];
        foreach ($this->faker->shuffle(array_values($mahasiswa)) as $m) {
            if (isset($this->sudahDiterima[$idBeasiswa][$m['id']])) {
                continue;
            }

            $semester = max(1, $m['semester'] - $selisihSemester);
            $ipk = round(min(4.0, max(2.0, $m['ipk'] + $this->faker->randomFloat(2, -0.12, 0.08))), 2);

            $item = [
                'm'        => $m,
                'semester' => $semester,
                'ipk'      => $ipk,
                'layak'    => $semester >= $beasiswa['MinSemester'] && $ipk >= $beasiswa['MinIpk'],
            ];

            if ($item['layak']) {
                $layak[] = $item;
            } else {
                $takLayak[] = $item;
            }
        }

        $jumlahTakLayak = min(count($takLayak), (int) round($jumlah * 0.12));
        $terpilih = array_slice($takLayak, 0, $jumlahTakLayak);
        $terpilih = array_merge($terpilih, array_slice($layak, 0, $jumlah - count($terpilih)));
        if (count($terpilih) < $jumlah) {
            $terpilih = array_merge(
                $terpilih,
                array_slice($takLayak, $jumlahTakLayak, $jumlah - count($terpilih))
            );
        }

        if (count($terpilih) < $jumlah) {
            $this->command?->warn("Pool mahasiswa kurang: diminta {$jumlah}, hanya " . count($terpilih));
        }

        $rentang = max(60, (int) $dibuka->diffInSeconds($batas, true));
        foreach ($terpilih as &$p) {
            $tgl = $dibuka->copy()->addSeconds((int) floor($rentang * sqrt($this->faker->randomFloat(4, 0, 1))));
            $tgl->setTime(
                $this->faker->numberBetween(7, 22),
                $this->faker->numberBetween(0, 59),
                $this->faker->numberBetween(0, 59)
            );
            if ($tgl->greaterThan($batas)) {
                $tgl = $batas->copy()->subMinutes($this->faker->numberBetween(5, 600));
            }
            if ($tgl->lessThan($dibuka)) {
                $tgl = $dibuka->copy()->addMinutes($this->faker->numberBetween(5, 600));
            }
            $p['tanggal'] = $tgl;
        }
        unset($p);

        usort($terpilih, fn ($a, $b) => $a['tanggal']->timestamp <=> $b['tanggal']->timestamp);

        $jumlahDiproses = (int) round(count($terpilih) * $diproses);
        $layakDiproses = [];
        foreach ($terpilih as $i => &$p) {
            $p['status'] = 'menunggu';
            if ($i < $jumlahDiproses) {
                if ($p['layak']) {
                    $layakDiproses[$i] = $p['ipk'];
                } else {
                    $p['status'] = 'ditolak';
                }
            }
        }
        unset($p);

        arsort($layakDiproses);
        $jumlahTerima = (int) round(count($layakDiproses) * 0.7);
        $n = 0;
        foreach (array_keys($layakDiproses) as $i) {
            if ($n < $jumlahTerima) {
                $terpilih[$i]['status'] = 'diterima';
                $this->sudahDiterima[$idBeasiswa][$terpilih[$i]['m']['id']] = true;
            } else {
                $terpilih[$i]['status'] = 'ditolak';
            }
            $n++;
        }

        return $terpilih;
    }


    private function daftarBeasiswa(): array
    {
        return [
            [
                'data' => [
                    'Nama' => 'Beasiswa Prestasi Nusantara',
                    'Penyelenggara' => 'Yayasan Nusantara Cerdas',
                    'Deskripsi' => 'Bantuan biaya pendidikan dan uang saku bulanan bagi mahasiswa berprestasi akademik dari seluruh Indonesia.',
                    'SyaratUtama' => 'Mahasiswa aktif S1, IPK minimal 3.50, melampirkan transkrip nilai dan surat rekomendasi dosen.',
                    'Jenjang' => 'S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 3,
                    'MinIpk' => 3.50,
                ],
                'periode' => [
                    ['Nama' => 'Gelombang 1 2026', 'buka' => -300, 'tutup' => -240, 'kuota' => 30, 'pendaftar' => 27, 'diproses' => 1.0],
                    ['Nama' => 'Gelombang 2 2026', 'buka' => -45, 'tutup' => 15, 'kuota' => 40, 'pendaftar' => 31, 'diproses' => 0.4],
                    ['Nama' => 'Gelombang 1 2027', 'buka' => 60, 'tutup' => 120, 'kuota' => 40, 'pendaftar' => 0, 'diproses' => 0],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Garuda Teknologi',
                    'Penyelenggara' => 'PT Garuda Digital Indonesia',
                    'Deskripsi' => 'Beasiswa untuk mahasiswa bidang teknologi informasi, termasuk kesempatan magang di perusahaan penyelenggara.',
                    'SyaratUtama' => 'Mahasiswa Informatika/Sistem Informasi/Teknik Komputer, IPK minimal 3.25, portofolio proyek.',
                    'Jenjang' => 'D3, S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 3,
                    'MinIpk' => 3.25,
                ],
                'periode' => [
                    // kuota penuh -> SudahMasuk == JumlahKursi
                    ['Nama' => 'Batch 1 2026', 'buka' => -200, 'tutup' => -150, 'kuota' => 20, 'pendaftar' => 20, 'diproses' => 1.0],
                    ['Nama' => 'Batch 2 2026', 'buka' => -20, 'tutup' => 25, 'kuota' => 25, 'pendaftar' => 14, 'diproses' => 0.3],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Cendekia Daerah',
                    'Penyelenggara' => 'Yayasan Cendekia Daerah',
                    'Deskripsi' => 'Dukungan pendidikan bagi mahasiswa dari daerah 3T dan daerah berkembang agar dapat menyelesaikan studi tepat waktu.',
                    'SyaratUtama' => 'Mahasiswa aktif, IPK minimal 3.00, surat keterangan domisili, dan surat keterangan penghasilan orang tua.',
                    'Jenjang' => 'D3, S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 2,
                    'MinIpk' => 3.00,
                ],
                'periode' => [
                    ['Nama' => 'Tahap I 2026', 'buka' => -270, 'tutup' => -210, 'kuota' => 50, 'pendaftar' => 38, 'diproses' => 1.0],
                    ['Nama' => 'Tahap II 2026', 'buka' => -10, 'tutup' => 30, 'kuota' => 50, 'pendaftar' => 22, 'diproses' => 0.2],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Pertukaran Pelajar Global',
                    'Penyelenggara' => 'Global Youth Exchange Foundation',
                    'Deskripsi' => 'Program pertukaran satu semester di universitas mitra luar negeri, mencakup biaya kuliah, akomodasi, dan tiket pesawat.',
                    'SyaratUtama' => 'Mahasiswa S1 semester 5 ke atas, IPK minimal 3.50, skor bahasa Inggris (IELTS/TOEFL) yang valid.',
                    'Jenjang' => 'S1',
                    'Lokasi' => 'Luar Negeri',
                    'MinSemester' => 5,
                    'MinIpk' => 3.50,
                ],
                'periode' => [
                    ['Nama' => 'Intake Semester Ganjil 2026/2027', 'buka' => -180, 'tutup' => -120, 'kuota' => 10, 'pendaftar' => 9, 'diproses' => 1.0],
                    // ditutup manual karena kuota penuh, padahal tanggal tutup belum lewat
                    ['Nama' => 'Intake Semester Ganjil 2027/2028', 'buka' => -5, 'tutup' => 40, 'kuota' => 12, 'pendaftar' => 12, 'diproses' => 0.0, 'tutup_manual' => true],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Peduli Pendidikan',
                    'Penyelenggara' => 'Yayasan Peduli Pendidikan Indonesia',
                    'Deskripsi' => 'Bantuan biaya kuliah per semester bagi mahasiswa dari keluarga kurang mampu.',
                    'SyaratUtama' => 'Mahasiswa aktif, IPK minimal 2.75, surat keterangan tidak mampu dari kelurahan.',
                    'Jenjang' => 'D3, S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 2,
                    'MinIpk' => 2.75,
                ],
                'periode' => [
                    ['Nama' => 'Semester Genap 2025/2026', 'buka' => -330, 'tutup' => -280, 'kuota' => 60, 'pendaftar' => 44, 'diproses' => 1.0],
                    ['Nama' => 'Semester Ganjil 2026/2027', 'buka' => -120, 'tutup' => -75, 'kuota' => 60, 'pendaftar' => 51, 'diproses' => 1.0],
                    ['Nama' => 'Semester Genap 2026/2027', 'buka' => 30, 'tutup' => 75, 'kuota' => 60, 'pendaftar' => 0, 'diproses' => 0],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Pemimpin Muda',
                    'Penyelenggara' => 'Nusantara Mandiri Foundation',
                    'Deskripsi' => 'Pembinaan kepemimpinan dan bantuan studi bagi mahasiswa aktif organisasi dengan rekam jejak kepemimpinan.',
                    'SyaratUtama' => 'Mahasiswa semester 5 ke atas, IPK minimal 3.30, pengalaman organisasi minimal 1 tahun, esai kepemimpinan.',
                    'Jenjang' => 'S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 5,
                    'MinIpk' => 3.30,
                ],
                'periode' => [
                    ['Nama' => 'Angkatan 2026', 'buka' => -90, 'tutup' => -40, 'kuota' => 15, 'pendaftar' => 11, 'diproses' => 1.0],
                    ['Nama' => 'Angkatan 2027', 'buka' => 20, 'tutup' => 80, 'kuota' => 15, 'pendaftar' => 0, 'diproses' => 0],
                ],
            ],
            [
                'data' => [
                    'Nama' => 'Beasiswa Riset Sains Terapan',
                    'Penyelenggara' => 'Institut Riset Nusantara',
                    'Deskripsi' => 'Pendanaan riset tugas akhir dan publikasi ilmiah bagi mahasiswa dengan proposal riset terapan.',
                    'SyaratUtama' => 'Mahasiswa semester 5 ke atas, IPK minimal 3.40, proposal riset dan surat persetujuan dosen pembimbing.',
                    'Jenjang' => 'S1',
                    'Lokasi' => 'Dalam Negeri',
                    'MinSemester' => 5,
                    'MinIpk' => 3.40,
                ],
                'periode' => [
                    ['Nama' => 'Gelombang I 2026', 'buka' => -35, 'tutup' => 10, 'kuota' => 15, 'pendaftar' => 9, 'diproses' => 0.5],
                ],
            ],
        ];
    }
}