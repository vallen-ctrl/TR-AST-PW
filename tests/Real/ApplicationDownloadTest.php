<?php

use App\Models\Memiliki;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
test('semua pengajuan punya berkas di storage', function () {
    $hilang = Memiliki::query()
        ->whereNotNull('UploadFilePath')
        ->pluck('UploadFilePath')
        ->reject(fn ($path) => Storage::disk('local')->exists($path));

    
        expect($hilang->all())->toBeEmpty();
});

test('guest diarahkan ke login saat mengunduh berkas', function () {
    $pengajuan = Memiliki::query()->whereNotNull('UploadFilePath')->firstOrFail();

    $this->get(route('applications.download', $pengajuan))
        ->assertRedirect(route('login'));
});

test('pemilik pengajuan bisa mengunduh berkasnya', function () {
    $pengajuan = Memiliki::query()->whereNotNull('UploadFilePath')->firstOrFail();
    $pemilik = User::query()->findOrFail($pengajuan->id_user);

    $this->actingAs($pemilik)
        ->get(route('applications.download', $pengajuan))
        ->assertOk()
        ->assertDownload($pengajuan->NamaFile);
});

test('berkas yang diunduh tidak kosong dan berformat PDF', function () {
    $pengajuan = Memiliki::query()->whereNotNull('UploadFilePath')->firstOrFail();
    $pemilik = User::query()->findOrFail($pengajuan->id_user);

    $response = $this->actingAs($pemilik)
        ->get(route('applications.download', $pengajuan));

    $response->assertOk();

    $isi = $response->streamedContent();

    expect(strlen($isi))->toBeGreaterThan(0);
    expect($isi)->toStartWith('%PDF');
});

test('admin bisa mengunduh berkas pengajuan siapa pun', function () {
    $admin = User::query()->where('role', 'admin')->firstOrFail();
    $pengajuan = Memiliki::query()
        ->whereNotNull('UploadFilePath')
        ->where('id_user', '!=', $admin->id)
        ->firstOrFail();

    $this->actingAs($admin)
        ->get(route('applications.download', $pengajuan))
        ->assertOk()
        ->assertDownload($pengajuan->NamaFile);
});

test('user lain tidak boleh mengunduh berkas milik orang lain', function () {
    $pengajuan = Memiliki::query()->whereNotNull('UploadFilePath')->firstOrFail();
    $penyusup = User::query()
        ->where('role', 'user')
        ->where('id', '!=', $pengajuan->id_user)
        ->firstOrFail();

    $this->actingAs($penyusup)
        ->get(route('applications.download', $pengajuan))
        ->assertForbidden();
});

test('berkas yang hilang dari storage mengembalikan 404', function () {
    $pengajuan = Memiliki::query()
        ->whereNotNull('UploadFilePath')
        ->get()
        ->first(fn ($m) => ! Storage::disk('local')->exists($m->UploadFilePath));

    if (! $pengajuan) {
        $this->markTestSkipped('Semua berkas ada di storage, tidak ada yang bisa dipakai untuk uji 404.');
    }

    $pemilik = User::query()->findOrFail($pengajuan->id_user);

    $this->actingAs($pemilik)
        ->get(route('applications.download', $pengajuan))
        ->assertNotFound();
});