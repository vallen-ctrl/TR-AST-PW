<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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
            ->with('periods')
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
        $periods = $data['periods'];
        unset($data['periods']);

        DB::transaction(function () use ($data, $periods) {
            $beasiswa = Beasiswa::create($data);

            $this->savePeriods($beasiswa, $periods);
        });

        return redirect()->route('admin.beasiswa.create')
            ->with('status', 'Beasiswa berhasil ditambahkan.');
    }

    /**
     * Form edit beasiswa.
     */
    public function edit(Beasiswa $beasiswa)
    {
        return view('admin.beasiswa.editbeasiswa', [
            'beasiswa' => $beasiswa->load('periods'),
        ]);
    }

    /**
     * Simpan perubahan beasiswa.
     */
    public function update(Request $request, Beasiswa $beasiswa)
    {
        $data = $this->validated($request, $beasiswa);
        $periods = $data['periods'];
        unset($data['periods']);

        DB::transaction(function () use ($beasiswa, $data, $periods) {
            $beasiswa->update($data);

            $this->savePeriods($beasiswa, $periods);
        });

        return redirect()->route('admin.beasiswa.index')
            ->with('status', 'Beasiswa berhasil diperbarui.');
    }

    /**
     * Sinkronkan daftar periode milik beasiswa.
     *
     * @param  array<int, array<string, mixed>>  $periods
     */
    private function savePeriods(Beasiswa $beasiswa, array $periods): void
    {
        $keptIds = [];

        foreach ($periods as $period) {
            $attributes = [
                'Nama' => $period['Nama'],
                'Dibuka' => Carbon::parse($period['Dibuka'])->startOfDay(),
                'Ditutup' => Carbon::parse($period['Ditutup'])->endOfDay(),
                'status' => $period['status'],
                'JumlahKursi' => (int) $period['JumlahKursi'],
            ];

            $existing = ! empty($period['id'])
                ? $beasiswa->periods()->whereKey($period['id'])->first()
                : null;

            if ($existing) {
                $existing->update($attributes);
                $keptIds[] = $existing->id;

                continue;
            }

            $keptIds[] = $beasiswa->periods()->create($attributes)->id;
        }

        $removedPeriods = $beasiswa->periods()->whereNotIn('id', $keptIds)->get();

        foreach ($removedPeriods as $period) {
            $jumlahPendaftar = $period->applications()->count();

            if ($jumlahPendaftar > 0) {
                throw ValidationException::withMessages([
                    'periods' => 'Periode "'.$period->Nama.'" tidak bisa dihapus karena sudah memiliki '
                        .$jumlahPendaftar.' pendaftar.',
                ]);
            }
        }

        $removedPeriods->each->delete();
    }

    /**
     * Aturan validasi yang dipakai bersama oleh tambah dan edit.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Beasiswa $beasiswa = null): array
    {
        $data = $request->validate([
            'Nama' => ['required', 'string', 'max:150'],
            'Penyelenggara' => ['required', 'string', 'max:150'],
            'Jenjang' => ['required', 'string', 'max:50'],
            'Lokasi' => ['required', 'string', 'max:100'],
            'MinSemester' => ['required', 'integer', 'min:1', 'max:14'],
            'MinIpk' => ['required', 'numeric', 'min:0', 'max:4'],
            'periods' => ['required', 'array', 'min:1'],
            'periods.*.id' => ['nullable', 'integer'],
            'periods.*.Nama' => ['required', 'string', 'max:255'],
            'periods.*.Dibuka' => ['required', 'date_format:Y-m-d'],
            'periods.*.Ditutup' => ['required', 'date_format:Y-m-d'],
            'periods.*.status' => ['required', Rule::in(['dibuka', 'ditutup'])],
            'periods.*.JumlahKursi' => ['required', 'integer', 'min:1', 'max:100000'],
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
            'periods.required' => 'Minimal satu periode wajib diisi.',
            'periods.array' => 'Data periode tidak valid.',
            'periods.min' => 'Minimal satu periode wajib diisi.',
            'periods.*.JumlahKursi.min' => 'Kuota pendaftaran minimal :min.',
        ], [
            'Nama' => 'Nama beasiswa',
            'Jenjang' => 'Program',
            'MinSemester' => 'Semester minimal',
            'MinIpk' => 'IPK minimal',
            'periods.*.Nama' => 'Nama periode',
            'periods.*.Dibuka' => 'Tanggal dibuka',
            'periods.*.Ditutup' => 'Tanggal ditutup',
            'periods.*.status' => 'Status periode',
            'periods.*.JumlahKursi' => 'Kuota pendaftaran',
            'SyaratUtama' => 'Syarat utama',
        ]);

        // Semua periode wajib lengkap dan rentang tanggalnya tidak boleh kembar.
        $rentang = [];

        foreach ($data['periods'] as $index => $period) {
            $dibuka = Carbon::parse($period['Dibuka']);
            $ditutup = Carbon::parse($period['Ditutup']);

            if ($ditutup->lessThan($dibuka)) {
                throw ValidationException::withMessages([
                    "periods.$index.Ditutup" => 'Tanggal ditutup tidak boleh sebelum tanggal dibuka.',
                ]);
            }

            $kunci = $dibuka->toDateString().'|'.$ditutup->toDateString();

            if (isset($rentang[$kunci])) {
                throw ValidationException::withMessages([
                    "periods.$index.Ditutup" => 'Rentang periode tidak boleh sama dengan periode lain.',
                ]);
            }

            $rentang[$kunci] = true;

            if ($beasiswa && ! empty($period['id'])) {
                $existing = $beasiswa->periods()->whereKey($period['id'])->first();

                if ($existing && (int) $period['JumlahKursi'] < $existing->SudahMasuk) {
                    throw ValidationException::withMessages([
                        "periods.$index.JumlahKursi" => 'Kuota pendaftaran tidak boleh kurang dari jumlah yang sudah terdaftar ('.$existing->SudahMasuk.' orang).',
                    ]);
                }
            }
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
        $current = $beasiswa->currentPeriod();
        $periods = $beasiswa->relationLoaded('periods')
            ? $beasiswa->periods
            : $beasiswa->periods()->get();

        return [
            'name' => $beasiswa->Nama,
            'institution' => $beasiswa->Penyelenggara ?? '-',
            'id' => $beasiswa->id,
            'status' => $status,
            'badge' => match ($status) {
                'open' => 'Buka',
                'not_open' => 'Belum Dibuka',
                'full' => 'Kuota Penuh',
                'closed' => 'Ditutup',
                default => 'Belum Dibuka',
            },
            'priority' => match ($status) {
                'open' => 0,
                'not_open' => 1,
                'full' => 2,
                'closed' => 2,
                default => 3,
            },
            'period_name' => $current?->Nama ?? '-',
            'quota' => $current?->JumlahKursi ?? 0,
            'taken' => $current?->SudahMasuk ?? 0,
            'remaining' => $current?->remainingQuota() ?? 0,
            'open_ts' => $current?->Dibuka?->getTimestamp() ?? 0,
            'open_date' => $current?->Dibuka?->locale('id')->translatedFormat('d F Y') ?? '-',
            'close_date' => $current?->Ditutup?->locale('id')->translatedFormat('d F Y') ?? '-',
            'periods' => $periods
                ->sortBy('Dibuka')
                ->map(fn ($period) => [
                    'id' => $period->id,
                    'name' => $period->Nama,
                    'open_date' => $period->Dibuka?->locale('id')->translatedFormat('d F Y') ?? '-',
                    'close_date' => $period->Ditutup?->locale('id')->translatedFormat('d F Y') ?? '-',
                    'quota' => $period->JumlahKursi,
                    'taken' => $period->SudahMasuk,
                    'remaining' => $period->remainingQuota(),
                    'status' => $period->displayStatus(),
                    'is_current' => $period->id === $current?->id,
                ])
                ->values()
                ->all(),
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
            return 'full';
        }

        return 'open';
    }
}
