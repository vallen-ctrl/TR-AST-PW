<?php

use App\Models\Beasiswa;
use App\Models\Memiliki;
use App\Models\User;

test('periode dengan pendaftar tidak bisa dihapus lewat edit', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create();

    $beasiswa = Beasiswa::create([
        'Nama' => 'Beasiswa Uji',
        'Penyelenggara' => 'Kampus Uji',
        'Jenjang' => 'S1',
        'Lokasi' => 'Dalam Negeri',
        'MinSemester' => 1,
        'MinIpk' => 3.00,
        'Deskripsi' => 'Deskripsi.',
        'SyaratUtama' => 'Syarat.',
    ]);

    $dipakai = $beasiswa->periods()->create([
        'Nama' => 'Periode Terpakai',
        'Dibuka' => '2026-01-01',
        'Ditutup' => '2026-02-01',
        'status' => 'ditutup',
        'JumlahKursi' => 10,
        'SudahMasuk' => 1,
    ]);

    $bebas = $beasiswa->periods()->create([
        'Nama' => 'Periode Bebas',
        'Dibuka' => '2026-03-01',
        'Ditutup' => '2026-04-01',
        'status' => 'ditutup',
        'JumlahKursi' => 10,
        'SudahMasuk' => 0,
    ]);

    Memiliki::create([
        'id_user' => $user->id,
        'id_beasiswa' => $beasiswa->id,
        'id_period' => $dipakai->id,
        'NamaUniversitas' => 'Universitas Uji',
        'Semester' => 1,
        'AlamatUniv' => 'Alamat',
        'UploadFilePath' => 'applications/uji.pdf',
        'NamaFile' => 'uji.pdf',
        'StatusDiterima' => 'menunggu',
        'ipk' => 3.5,
    ]);

    $payload = [
        'Nama' => 'Beasiswa Uji',
        'Penyelenggara' => 'Kampus Uji',
        'Jenjang' => 'S1',
        'Lokasi' => 'Dalam Negeri',
        'MinSemester' => 1,
        'MinIpk' => 3.00,
        'Deskripsi' => 'Deskripsi.',
        'SyaratUtama' => 'Syarat.',
        'periods' => [
            [
                'id' => $bebas->id,
                'Nama' => 'Periode Bebas',
                'Dibuka' => '2026-03-01',
                'Ditutup' => '2026-04-01',
                'status' => 'ditutup',
                'JumlahKursi' => 10,
            ],
        ],
    ];

    $this->actingAs($admin)
        ->put(route('admin.beasiswa.update', $beasiswa), $payload)
        ->assertSessionHasErrors('periods');

    expect($dipakai->fresh())->not->toBeNull();
    expect($bebas->fresh())->not->toBeNull();
});

test('periode tanpa pendaftar tetap bisa dihapus', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $beasiswa = Beasiswa::create([
        'Nama' => 'Beasiswa Uji',
        'Penyelenggara' => 'Kampus Uji',
        'Jenjang' => 'S1',
        'Lokasi' => 'Dalam Negeri',
        'MinSemester' => 1,
        'MinIpk' => 3.00,
        'Deskripsi' => 'Deskripsi.',
        'SyaratUtama' => 'Syarat.',
    ]);

    $bebas = $beasiswa->periods()->create([
        'Nama' => 'Periode Bebas',
        'Dibuka' => '2026-03-01',
        'Ditutup' => '2026-04-01',
        'status' => 'ditutup',
        'JumlahKursi' => 10,
        'SudahMasuk' => 0,
    ]);

    $payload = [
        'Nama' => 'Beasiswa Uji',
        'Penyelenggara' => 'Kampus Uji',
        'Jenjang' => 'S1',
        'Lokasi' => 'Dalam Negeri',
        'MinSemester' => 1,
        'MinIpk' => 3.00,
        'Deskripsi' => 'Deskripsi.',
        'SyaratUtama' => 'Syarat.',
        'periods' => [
            [
                'Nama' => 'Periode Baru',
                'Dibuka' => '2026-05-01',
                'Ditutup' => '2026-06-01',
                'status' => 'ditutup',
                'JumlahKursi' => 10,
            ],
        ],
    ];

    $this->actingAs($admin)
        ->put(route('admin.beasiswa.update', $beasiswa), $payload)
        ->assertRedirect(route('admin.beasiswa.index'));

    expect($bebas->fresh())->toBeNull();
    expect($beasiswa->periods()->count())->toBe(1);
});
