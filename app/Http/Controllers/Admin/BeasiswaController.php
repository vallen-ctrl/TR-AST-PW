<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BeasiswaController extends Controller
{
    /**
     * Form tambah beasiswa.
     */
    public function create()
    {
        return view('admin.beasiswa.addbeasiswa');
    }

    /**
     * Simpan beasiswa baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Nama' => ['required', 'string', 'max:150'],
            'Penyelenggara' => ['required', 'string', 'max:150'],
            'Jenjang' => ['required', 'string', 'max:50'],
            'Lokasi' => ['required', 'string', 'max:100'],
            'MinSemester' => ['required', 'integer', 'min:1', 'max:14'],
            'MinIpk' => ['required', 'numeric', 'min:0', 'max:4'],
            'JumlahKursi' => ['required', 'integer', 'min:1', 'max:100000'],
            'Dibuka' => ['required', 'date_format:Y-m-d'],
            'Ditutup' => ['required', 'date_format:Y-m-d', 'after_or_equal:Dibuka'],
            'Deskripsi' => ['required', 'string', 'max:5000'],
            'SyaratUtama' => ['required', 'string', 'max:5000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'max.string' => ':attribute maksimal :max karakter.',
            'date_format' => ':attribute tidak valid.',
            'after_or_equal' => 'Tanggal ditutup tidak boleh sebelum tanggal dibuka.',
        ], [
            'Nama' => 'Nama beasiswa',
            'Jenjang' => 'Program',
            'MinSemester' => 'Semester minimal',
            'MinIpk' => 'IPK minimal',
            'JumlahKursi' => 'Kuota',
            'Dibuka' => 'Tanggal dibuka',
            'Ditutup' => 'Tanggal ditutup',
            'SyaratUtama' => 'Syarat utama',
        ]);

        Beasiswa::create([
            ...$data,
            'Dibuka' => Carbon::parse($data['Dibuka'])->startOfDay(),
            'Ditutup' => Carbon::parse($data['Ditutup'])->endOfDay(),
            'SudahMasuk' => 0,
            'status' => 'dibuka',
        ]);

        return redirect()->route('admin.beasiswa.create')
            ->with('status', 'Beasiswa berhasil ditambahkan.');
    }
}
