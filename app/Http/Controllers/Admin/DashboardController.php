<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Memiliki;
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
            ->with(['user', 'beasiswa'])
            ->when($status !== '', fn ($query) => $query->where('StatusDiterima', $status))
            ->orderByDesc('TanggalDaftar')
            ->get();

        $total = Memiliki::query()
            ->selectRaw('StatusDiterima, COUNT(*) AS total')
            ->groupBy('StatusDiterima')
            ->pluck('total', 'StatusDiterima');

        return view('admin.dashboard', [
            'pengajuan' => $pengajuan,
            'status' => $status,
            'jumlah' => collect($daftarStatus)->mapWithKeys(fn ($s) => [$s => (int) ($total[$s] ?? 0)]),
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
            // Urutan kunci sama dengan saat pengajuan dikirim: beasiswa dulu.
            $beasiswa = Beasiswa::query()->lockForUpdate()->findOrFail($pengajuan->id_beasiswa);
            $data = Memiliki::query()->lockForUpdate()->findOrFail($pengajuan->id);

            if ($data->StatusDiterima !== 'menunggu') {
                return ['error', 'Pengajuan ini sudah diproses.'];
            }

            if ($aksi === 'setujui') {
                $diterima = Memiliki::query()
                    ->where('id_beasiswa', $beasiswa->id)
                    ->where('StatusDiterima', 'diterima')
                    ->count();

                if ($diterima >= $beasiswa->JumlahKursi) {
                    return ['error', 'Kuota beasiswa sudah penuh. Pengajuan belum disetujui.'];
                }

                $data->update(['StatusDiterima' => 'diterima']);

                return ['status', 'Pengajuan berhasil disetujui.'];
            }

            $data->update(['StatusDiterima' => 'ditolak']);

            // Pengajuan yang ditolak mengembalikan satu kursi.
            if ($beasiswa->SudahMasuk > 0) {
                $beasiswa->decrement('SudahMasuk');
            }

            return ['status', 'Pengajuan berhasil ditolak.'];
        });

        return back()->with($jenis, $pesan);
    }
}
