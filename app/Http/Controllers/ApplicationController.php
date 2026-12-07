<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Memiliki;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Memiliki::query()
            ->with(['beasiswa', 'period'])
            ->where('id_user', auth()->id())
            ->orderByDesc('TanggalDaftar')
            ->get();

        return view('dashboard', [
            'applications' => $applications,
        ]);
    }

public function download(Request $request, Memiliki $pengajuan)
{
    $user = $request->user();

    abort_unless(
        $user->role === 'admin' || $pengajuan->id_user === $user->id,
        403
    );

    $path = $pengajuan->UploadFilePath;

    abort_unless(
        $path && Storage::disk('local')->exists($path),
        404,
        'Berkas tidak ditemukan.'
    );

    return Storage::disk('local')->download(
        $path,
        $pengajuan->NamaFile ?: basename($path)
    );
}
    public function create(Request $request, Beasiswa $beasiswa)
    {
        $period = $beasiswa->currentPeriod();

        if (! $period || $beasiswa->isClosed()) {
            return redirect()->route('dashboard')
                ->with('error', 'Beasiswa ini sudah ditutup.');
        }

        if ($beasiswa->hasNotOpened()) {
            return redirect()->route('dashboard')
                ->with('error', 'Beasiswa ini belum dibuka.');
        }

        if ($period->isFull()) {
            return redirect()->route('dashboard')
                ->with('error', 'Kuota pendaftaran periode ini sudah penuh.');
        }

        $alreadyApplied = Memiliki::query()
            ->where('id_user', $request->user()->id)
            ->where('id_beasiswa', $beasiswa->id)
            ->where('id_period', $period->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->route('dashboard')
                ->with('error', 'Kamu sudah pernah mengajukan beasiswa ini pada periode tersebut.');
        }

        return view('apply', [
            'scholarship' => $beasiswa,
            'period' => $period,
        ]);
    }

    public function store(Request $request, Beasiswa $beasiswa)
    {
        $validated = $request->validate([
            'NamaUniversitas' => ['required', 'string', 'max:255'],
            'AlamatUniv' => ['required', 'string', 'max:1000'],
            'Semester' => ['required', 'integer', 'min:1', 'max:14'],
            'ipk' => ['required', 'numeric', 'min:0', 'max:4'],
            'document' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'NamaUniversitas.required' => 'Nama universitas wajib diisi.',
            'NamaUniversitas.max' => 'Nama universitas maksimal 255 karakter.',
            'AlamatUniv.required' => 'Alamat universitas wajib diisi.',
            'AlamatUniv.max' => 'Alamat universitas maksimal 1000 karakter.',
            'Semester.required' => 'Semester wajib diisi.',
            'Semester.integer' => 'Semester harus berupa angka.',
            'Semester.min' => 'Semester minimal 1.',
            'Semester.max' => 'Semester maksimal 14.',
            'ipk.required' => 'IPK wajib diisi.',
            'ipk.numeric' => 'IPK harus berupa angka.',
            'ipk.min' => 'IPK minimal 0.',
            'ipk.max' => 'IPK maksimal 4.',
            'document.required' => 'Berkas persyaratan wajib diunggah.',
            'document.file' => 'Berkas persyaratan tidak valid.',
            'document.mimes' => 'Berkas harus berformat PDF.',
            'document.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $storedPath = null;

        try {
            DB::transaction(function () use ($request, $beasiswa, $validated, &$storedPath) {

                $scholarship = Beasiswa::query()
                    ->whereKey($beasiswa->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $periode = $scholarship->currentPeriod();

                if (! $periode || $scholarship->isClosed() || $scholarship->hasNotOpened()) {
                    throw ValidationException::withMessages([
                        'pengajuan' => 'Beasiswa ini sudah tidak bisa diajukan.',
                    ]);
                }

                $periode = Period::query()
                    ->whereKey($periode->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($periode->isFull()) {
                    throw ValidationException::withMessages([
                        'pengajuan' => 'Kuota pendaftaran periode ini sudah penuh.',
                    ]);
                }

                if ((int) $validated['Semester'] < $scholarship->MinSemester) {
                    throw ValidationException::withMessages([
                        'Semester' => 'Semester minimal untuk beasiswa ini adalah '.$scholarship->MinSemester.'.',
                    ]);
                }

                if ((float) $validated['ipk'] < (float) $scholarship->MinIpk) {
                    throw ValidationException::withMessages([
                        'ipk' => 'IPK minimal untuk beasiswa ini adalah '.number_format($scholarship->MinIpk, 2).'.',
                    ]);
                }

                $alreadyApplied = Memiliki::query()
                    ->where('id_user', $request->user()->id)
                    ->where('id_beasiswa', $scholarship->id)
                    ->where('id_period', $periode->id)
                    ->exists();

                if ($alreadyApplied) {
                    throw ValidationException::withMessages([
                        'pengajuan' => 'Kamu sudah pernah mengajukan beasiswa ini pada periode tersebut.',
                    ]);
                }

                $file = $request->file('document');
                $storedPath = $file->store('applications', 'local');

                Memiliki::create([
                    'id_user' => $request->user()->id,
                    'id_beasiswa' => $scholarship->id,
                    'id_period' => $periode->id,
                    'NamaUniversitas' => $validated['NamaUniversitas'],
                    'Semester' => $validated['Semester'],
                    'AlamatUniv' => $validated['AlamatUniv'],
                    'UploadFilePath' => $storedPath,
                    'NamaFile' => $file->getClientOriginalName(),
                    'TanggalDaftar' => now(),
                    'StatusDiterima' => 'menunggu',
                    'ipk' => $validated['ipk'],
                ]);

                $periode->increment('SudahMasuk');
            });
        } catch (\Throwable $exception) {

            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $exception;
        }

        return redirect()->route('dashboard')
            ->with('status', 'Pengajuan berhasil dikirim. Pantau statusnya di halaman ini.');
    }
}
