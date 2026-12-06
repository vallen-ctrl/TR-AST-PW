<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda beserta daftar beasiswa.
     */
    public function index(Request $request)
    {
        $filters = [
            'program' => $request->query('program'),
            'lokasi' => $request->query('lokasi'),
            'semester' => $request->query('semester'),
            'q' => trim((string) $request->query('q')) //GADRUDA,
        ];

        $scholarships = Beasiswa::query()
            ->with('periods')
            ->when($filters['program'], fn ($query, $program) => $query->where('Jenjang', $program))
            ->when($filters['lokasi'], fn ($query, $lokasi) => $query->where('Lokasi', $lokasi))
                                                                                //"WHERE MinSemester <= 3"
            ->when($filters['semester'], fn ($query, $semester) => $query->where('MinSemester', '<=', (int) $semester))
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $keyword = '%'.$filters['q'].'%';

                $query->where(function ($query) use ($keyword) {
                    // WHERE Nama like '%GADRUDA%' OR Penyelenggara like '%GADRUDA%'
                    $query->where('Nama', 'like', $keyword)
                        ->orWhere('Penyelenggara', 'like', $keyword);
                });
            })
            ->get()
            ->map(fn (Beasiswa $beasiswa) => $this->present($beasiswa))
            ->sortBy(fn (array $item) => [$item['priority'], $item['open_ts']])
            ->values();

        return view('home', [
            'scholarships' => $scholarships,
            'filters' => $filters,
            'programs' => Beasiswa::query()->distinct()->orderBy('Jenjang')->pluck('Jenjang'),
            'locations' => Beasiswa::query()->distinct()->orderBy('Lokasi')->pluck('Lokasi'),
            'semesters' => range(1, 8),
        ]);
    }

    /**
     * Ubah model beasiswa menjadi data yang dipakai kartu di beranda.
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
