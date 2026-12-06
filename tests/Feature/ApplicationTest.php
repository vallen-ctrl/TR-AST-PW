<?php

use App\Models\Beasiswa;
use App\Models\Memiliki;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function scholarshipForApplication(array $overrides = []): Beasiswa
{
    $period = [
        'Nama' => $overrides['NamaPeriode'] ?? 'Periode Uji',
        'Dibuka' => $overrides['Dibuka'] ?? now()->subDay(),
        'Ditutup' => $overrides['Ditutup'] ?? now()->addMonth(),
        'status' => $overrides['status'] ?? 'dibuka',
        'JumlahKursi' => $overrides['JumlahKursi'] ?? 5,
        'SudahMasuk' => $overrides['SudahMasuk'] ?? 0,
    ];

    unset(
        $overrides['NamaPeriode'],
        $overrides['Dibuka'],
        $overrides['Ditutup'],
        $overrides['status'],
        $overrides['JumlahKursi'],
        $overrides['SudahMasuk'],
    );

    $beasiswa = Beasiswa::create(array_merge([
        'Nama' => 'Beasiswa Uji',
        'Penyelenggara' => 'Universitas Uji',
        'Deskripsi' => 'Deskripsi beasiswa uji.',
        'SyaratUtama' => 'Mahasiswa aktif minimal semester 3.',
        'Jenjang' => 'S1',
        'Lokasi' => 'Dalam Negeri',
        'MinSemester' => 3,
        'MinIpk' => 3.00,
    ], $overrides));

    $beasiswa->periods()->create($period);

    return $beasiswa;
}

function applicationPayload(array $overrides = []): array
{
    return array_merge([
        'NamaUniversitas' => 'Universitas Uji',
        'AlamatUniv' => 'Jl. Uji No. 1',
        'Semester' => 4,
        'ipk' => 3.50,
        'document' => UploadedFile::fake()->create('berkas.pdf', 100, 'application/pdf'),
    ], $overrides);
}

test('guest diarahkan ke login saat membuka form pengajuan', function () {
    $beasiswa = scholarshipForApplication();

    $this->get(route('applications.create', $beasiswa))
        ->assertRedirect(route('login'));
});

test('user bisa membuka form pengajuan', function () {
    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $this->actingAs($user)
        ->get(route('applications.create', $beasiswa))
        ->assertOk()
        ->assertSee('Formulir pengajuan')
        ->assertSee($beasiswa->Nama)
        ->assertSee('Kirim pengajuan');
});

test('user bisa mengirim pengajuan dan data masuk ke tabel memiliki', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $response = $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload());

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('status');

    $this->assertDatabaseHas('memiliki', [
        'id_user' => $user->id,
        'id_beasiswa' => $beasiswa->id,
        'id_period' => $beasiswa->periods()->first()->id,
        'NamaUniversitas' => 'Universitas Uji',
        'AlamatUniv' => 'Jl. Uji No. 1',
        'Semester' => 4,
        'StatusDiterima' => 'menunggu',
    ]);

    expect($beasiswa->periods()->first()->SudahMasuk)->toBe(1);

    $application = Memiliki::firstOrFail();
    Storage::disk('local')->assertExists($application->UploadFilePath);
});

test('pengajuan ganda untuk beasiswa yang sama ditolak', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload())
        ->assertRedirect(route('dashboard'));

    $response = $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload());

    $response->assertSessionHasErrors('pengajuan');
    expect(Memiliki::count())->toBe(1);
    expect($beasiswa->periods()->first()->SudahMasuk)->toBe(1);
});

test('pengajuan ditolak jika semester di bawah minimal', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $response = $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload(['Semester' => 2]));

    $response->assertSessionHasErrors('Semester');
    expect(Memiliki::count())->toBe(0);
    expect($beasiswa->periods()->first()->SudahMasuk)->toBe(0);
});

test('pengajuan ditolak jika ipk di bawah minimal', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $response = $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload(['ipk' => 2.50]));

    $response->assertSessionHasErrors('ipk');
    expect(Memiliki::count())->toBe(0);
    expect($beasiswa->periods()->first()->SudahMasuk)->toBe(0);
});

test('pengajuan ditolak jika kuota beasiswa sudah penuh', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication(['JumlahKursi' => 1, 'SudahMasuk' => 1]);

    $response = $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload());

    $response->assertSessionHasErrors('pengajuan');
    expect(Memiliki::count())->toBe(0);
});

test('halaman status menampilkan pengajuan dari tabel memiliki', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $beasiswa = scholarshipForApplication();

    $this->actingAs($user)
        ->post(route('applications.store', $beasiswa), applicationPayload())
        ->assertRedirect(route('dashboard'));

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Beasiswa Uji')
        ->assertSee('Universitas Uji')
        ->assertSee('menunggu');
});
