<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Tambah kolom relasi. Sementara nullable supaya data lama tidak error.
        Schema::table('beasiswa', function (Blueprint $table) {
            // beasiswa.id & periods.id = INTEGER unsigned -> unsignedInteger, BUKAN foreignId
            $table->unsignedInteger('id_period')->nullable()->after('id');
            $table->foreign('id_period')
                ->references('id')
                ->on('periods')
                ->restrictOnDelete();
        });

        // 2) Pindahkan data lama: satu periode per kombinasi Dibuka/Ditutup/status yang unik.
        $kombinasi = DB::table('beasiswa')
            ->select('Dibuka', 'Ditutup', 'status')
            ->distinct()
            ->get();

        foreach ($kombinasi as $row) {
            $periodId = DB::table('periods')->insertGetId([
                'Nama'    => 'Periode ' . Carbon::parse($row->Dibuka)->format('Y-m-d'),
                'Dibuka'  => $row->Dibuka,
                'Ditutup' => $row->Ditutup,
                'status'  => $row->status,
            ]);

            DB::table('beasiswa')
                ->where('Dibuka', $row->Dibuka)
                ->where('Ditutup', $row->Ditutup)
                ->where('status', $row->status)
                ->update(['id_period' => $periodId]);
        }
    }

    public function down(): void
    {
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dropForeign(['id_period']);
            $table->dropColumn('id_period');
        });

        // Baris periods hasil backfill ikut hilang saat migration create_periods di-rollback.
    }
};
