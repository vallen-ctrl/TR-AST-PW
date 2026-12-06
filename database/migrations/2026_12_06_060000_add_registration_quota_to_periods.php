<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kuota pendaftaran sekarang dimiliki tiap periode.
        Schema::table('periods', function (Blueprint $table) {
            $table->unsignedInteger('JumlahKursi')->nullable()->after('status');
            $table->unsignedInteger('SudahMasuk')->default(0)->after('JumlahKursi');
        });

        // Pengajuan perlu mencatat periode yang dipilih.
        Schema::table('memiliki', function (Blueprint $table) {
            $table->unsignedInteger('id_period')->nullable()->after('id_beasiswa');
            $table->foreign('id_period')
                ->references('id')
                ->on('periods')
                ->restrictOnDelete();
        });

        foreach (DB::table('beasiswa')->get() as $beasiswa) {
            $periods = DB::table('periods')
                ->where('id_beasiswa', $beasiswa->id)
                ->orderBy('Dibuka')
                ->get();

            if ($periods->isEmpty()) {
                continue;
            }

            $periodeAktif = $this->currentPeriod($periods);

            foreach ($periods as $period) {
                DB::table('periods')->where('id', $period->id)->update([
                    'JumlahKursi' => $beasiswa->JumlahKursi,
                    // Hitungan lama tidak bisa dipecah per periode, jadi
                    // seluruhnya ditempatkan pada periode terdekat.
                    'SudahMasuk' => $period->id === $periodeAktif->id
                        ? $beasiswa->SudahMasuk
                        : 0,
                ]);
            }

            DB::table('memiliki')
                ->where('id_beasiswa', $beasiswa->id)
                ->update(['id_period' => $periodeAktif->id]);
        }

        Schema::table('periods', function (Blueprint $table) {
            $table->unsignedInteger('JumlahKursi')->nullable(false)->change();
        });

        Schema::table('memiliki', function (Blueprint $table) {
            $table->unsignedInteger('id_period')->nullable(false)->change();
        });

        // Kuota dan jumlah terdaftar tidak lagi disimpan di beasiswa.
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dropColumn(['JumlahKursi', 'SudahMasuk']);
        });
    }

    public function down(): void
    {
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->unsignedInteger('JumlahKursi')->default(0)->after('Deskripsi');
            $table->unsignedInteger('SudahMasuk')->default(0)->after('JumlahKursi');
        });

        foreach (DB::table('beasiswa')->get() as $beasiswa) {
            $periods = DB::table('periods')
                ->where('id_beasiswa', $beasiswa->id)
                ->get();

            DB::table('beasiswa')->where('id', $beasiswa->id)->update([
                'JumlahKursi' => $periods->sum('JumlahKursi'),
                'SudahMasuk' => $periods->sum('SudahMasuk'),
            ]);
        }

        Schema::table('memiliki', function (Blueprint $table) {
            $table->dropForeign(['id_period']);
            $table->dropColumn('id_period');
        });

        Schema::table('periods', function (Blueprint $table) {
            $table->dropColumn(['JumlahKursi', 'SudahMasuk']);
        });
    }

    /**
     * Periode yang dianggap terdekat: sedang buka, lalu yang akan datang,
     * lalu periode terakhir.
     */
    private function currentPeriod($periods): object
    {
        $now = Carbon::now();

        $periodeAktif = $periods->first(fn ($period) => $period->status === 'dibuka'
            && Carbon::parse($period->Dibuka)->lessThanOrEqualTo($now)
            && Carbon::parse($period->Ditutup)->greaterThanOrEqualTo($now));

        if (! $periodeAktif) {
            $periodeAktif = $periods->first(fn ($period) => $period->status === 'dibuka'
                && Carbon::parse($period->Dibuka)->greaterThan($now));
        }

        return $periodeAktif ?? $periods->sortByDesc('Ditutup')->first();
    }
};
