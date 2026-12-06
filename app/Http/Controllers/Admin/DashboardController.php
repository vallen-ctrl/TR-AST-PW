<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Memiliki;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /**
     * Daftar pengajuan masuk beserta jumlah per status.
     */
    public function index(Request $request)
    {
        $daftarStatus = ['menunggu', 'diterima', 'ditolak'];

        $status = $request->query('status');
        $status = in_array($status, $daftarStatus, true) ? $status : '';

        $pengajuan = Memiliki::query()
            ->with(['user', 'beasiswa', 'period'])
            ->when($status !== '', fn ($query) => $query->where('StatusDiterima', $status))
            ->orderByDesc('TanggalDaftar')
            ->get();

        $total = Memiliki::query()
            ->selectRaw('StatusDiterima, COUNT(*) AS total')
            ->groupBy('StatusDiterima')
            ->pluck('total', 'StatusDiterima');

        // Semua beasiswa yang pernah dibuat, tanpa melihat status periodenya.
        $totalBeasiswa = (int) Beasiswa::query()
            ->selectRaw('SUM(1) AS total')
            ->value('total');

        // Semua pendaftar yang berhasil mengirim pengajuan, apa pun statusnya.
        $totalPendaftar = Memiliki::query()->count();

        return view('admin.dashboard', [
            'pengajuan' => $pengajuan,
            'status' => $status,
            'jumlah' => collect($daftarStatus)->mapWithKeys(fn ($s) => [$s => (int) ($total[$s] ?? 0)]),
            'totalBeasiswa' => $totalBeasiswa,
            'totalPendaftar' => $totalPendaftar,
        ]);
    }

    /**
     * Setujui atau tolak satu pengajuan.
     */
    public function update(Request $request, Memiliki $pengajuan)
    {
        $aksi = $request->validate([
            'aksi' => ['required', Rule::in(['setujui', 'tolak'])],
        ])['aksi'];

        [$jenis, $pesan] = DB::transaction(function () use ($pengajuan, $aksi) {
            // Urutan kunci sama dengan saat pengajuan dikirim: beasiswa, periode, lalu pengajuan.
            Beasiswa::query()->lockForUpdate()->findOrFail($pengajuan->id_beasiswa);
            $periode = Period::query()->lockForUpdate()->findOrFail($pengajuan->id_period);
            $data = Memiliki::query()->lockForUpdate()->findOrFail($pengajuan->id);

            if ($data->StatusDiterima !== 'menunggu') {
                return ['error', 'Pengajuan ini sudah diproses.'];
            }

            if ($aksi === 'setujui') {
                $diterima = Memiliki::query()
                    ->where('id_period', $periode->id)
                    ->where('StatusDiterima', 'diterima')
                    ->count();

                if ($diterima >= $periode->JumlahKursi) {
                    return ['error', 'Kuota pendaftaran periode ini sudah penuh. Pengajuan belum disetujui.'];
                }

                $data->update(['StatusDiterima' => 'diterima']);

                return ['status', 'Pengajuan berhasil disetujui.'];
            }

            $data->update(['StatusDiterima' => 'ditolak']);

            // Pengajuan yang ditolak mengembalikan satu kursi pada periode terkait.
            if ($periode->SudahMasuk > 0) {
                $periode->decrement('SudahMasuk');
            }

            return ['status', 'Pengajuan berhasil ditolak.'];
        });

        return back()->with($jenis, $pesan);
    }
}
