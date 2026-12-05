<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BeasiswaController extends Controller
{
    /**
     * Daftar semua beasiswa yang sudah dibuat (tampilan seperti beranda).
     */
    public function index(Request $request)
    {
        $filters = [
            'program' => $request->query('program'),
            'lokasi' => $request->query('lokasi'),
            'semester' => $request->query('semester'),
            'q' => trim((string) $request->query('q')),
        ];

        $scholarships = Beasiswa::query()
            ->when($filters['program'], fn ($query, $program) => $query->where('Jenjang', $program))
            ->when($filters['lokasi'], fn ($query, $lokasi) => $query->where('Lokasi', $lokasi))
            ->when($filters['semester'], fn ($query, $semester) => $query->where('MinSemester', '<=', (int) $semester))
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $keyword = '%'.$filters['q'].'%';

                $query->where(function ($query) use ($keyword) {
                    $query->where('Nama', 'like', $keyword)
                        ->orWhere('Penyelenggara', 'like', $keyword);
                });
            })
            ->get()
            ->map(fn (Beasiswa $beasiswa) => $this->present($beasiswa))
            ->sortBy(fn (array $item) => [$item['priority'], $item['open_ts']])
            ->values();

        return view('admin.beasiswa.daftarbeasiswa', [
            'scholarships' => $scholarships,
            'filters' => $filters,
            'programs' => Beasiswa::query()->distinct()->orderBy('Jenjang')->pluck('Jenjang'),
            'locations' => Beasiswa::query()->distinct()->orderBy('Lokasi')->pluck('Lokasi'),
            'semesters' => range(1, 8),
        ]);
    }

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
        $data = $this->validated($request);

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

    /**
     * Form edit beasiswa.
     */
    public function edit(Beasiswa $beasiswa)
    {
        return view('admin.beasiswa.editbeasiswa', [
            'beasiswa' => $beasiswa,
        ]);
    }

    /**
     * Simpan perubahan beasiswa.
     */
    public function update(Request $request, Beasiswa $beasiswa)
    {
        $data = $this->validated($request, $beasiswa);

        $beasiswa->update([
            ...$data,
            'Dibuka' => Carbon::parse($data['Dibuka'])->startOfDay(),
            'Ditutup' => Carbon::parse($data['Ditutup'])->endOfDay(),
        ]);

        return redirect()->route('admin.beasiswa.index')
            ->with('status', 'Beasiswa berhasil diperbarui.');
    }

    /**
     * Aturan validasi yang dipakai bersama oleh tambah dan edit.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Beasiswa $beasiswa = null): array
    {
        // Saat edit, kuota tidak boleh lebih kecil dari jumlah yang sudah masuk.
        $minKuota = max(1, (int) ($beasiswa?->SudahMasuk ?? 0));

        $data = $request->validate([
            'Nama' => ['required', 'string', 'max:150'],
            'Penyelenggara' => ['required', 'string', 'max:150'],
            'Jenjang' => ['required', 'string', 'max:50'],
            'Lokasi' => ['required', 'string', 'max:100'],
            'MinSemester' => ['required', 'integer', 'min:1', 'max:14'],
            'MinIpk' => ['required', 'numeric', 'min:0', 'max:4'],
            'JumlahKursi' => ['required', 'integer', 'min:'.$minKuota, 'max:100000'],
            'status' => [Rule::in(["dibuka", "ditutup"])], //tambah bagian ini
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
            'JumlahKursi.min' => 'Kuota tidak boleh kurang dari jumlah yang sudah masuk (minimal :min).',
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

        // Cegah membuka kembali beasiswa yang tanggal tutupnya sudah lewat.
        if (
            $beasiswa
            && $beasiswa->status === 'ditutup'
            && ($data['status'] ?? $beasiswa->status) === 'dibuka'
            && Carbon::parse($data['Ditutup'])->endOfDay()->lessThan(now())
        ) {
            throw ValidationException::withMessages([
                'status' => 'Status tidak dapat diubah menjadi dibuka karena tanggal ditutup sudah lewat.',
            ]);
        }

        return $data;
    }

    /**
     * Ubah model beasiswa menjadi data yang dipakai kartu.
     *
     * @return array<string, mixed>
     */
    private function present(Beasiswa $beasiswa): array
    {
        $status = $this->statusFor($beasiswa);

        return [
            'name' => $beasiswa->Nama,
            'institution' => $beasiswa->Penyelenggara ?? '-',
            'id' => $beasiswa->id,
            'status' => $status,
            'badge' => match ($status) {
                'open' => 'Buka',
                'soon' => 'Segera Dibuka',
                'closed' => 'Ditutup',
                default => 'Belum Dibuka',
            },
            'priority' => match ($status) {
                'open' => 0,
                'soon' => 1,
                'closed' => 2,
                default => 3,
            },
            'quota' => $beasiswa->JumlahKursi,
            'taken' => $beasiswa->SudahMasuk,
            'open_ts' => $beasiswa->Dibuka?->getTimestamp() ?? 0,
            'open_date' => $beasiswa->Dibuka?->locale('id')->translatedFormat('d F Y') ?? '-',
            'close_date' => $beasiswa->Ditutup?->locale('id')->translatedFormat('d F Y') ?? '-',
            'program' => $beasiswa->Jenjang,
            'lokasi' => $beasiswa->Lokasi,
            'min_semester' => $beasiswa->MinSemester,
            'min_ipk' => $beasiswa->MinIpk,
            'requirements' => $beasiswa->SyaratUtama,
        ];
    }

    /**
     * Tentukan status tampilan dari tanggal dan sisa kuota.
     */
    private function statusFor(Beasiswa $beasiswa): string
    {
        if ($beasiswa->isClosed()) {
            return 'closed';
        }

        if ($beasiswa->hasNotOpened()) {
            return 'not_open';
        }

        if ($beasiswa->isFull()) {
            return 'soon';
        }

        return 'open';
    }
}