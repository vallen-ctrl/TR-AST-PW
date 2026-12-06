<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        // id_period sudah terisi semua oleh migration sebelumnya -> wajib NOT NULL.
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->unsignedInteger('id_period')->nullable(false)->change();
        });

        // Dibuka, Ditutup, status sekarang milik periods.
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dropColumn(['Dibuka', 'Ditutup', 'status']);
        });
    }

    public function down(): void
    {
        // Kembalikan kolom lama (sementara nullable agar bisa diisi ulang dari periods).
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dateTime('Dibuka')->nullable()->after('JumlahKursi');
            $table->dateTime('Ditutup')->nullable()->after('Dibuka');
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka')->after('SudahMasuk');
        });

        DB::table('beasiswa')
            ->join('periods', 'periods.id', '=', 'beasiswa.id_period')
            ->update([
                'beasiswa.Dibuka'  => DB::raw('periods.Dibuka'),
                'beasiswa.Ditutup' => DB::raw('periods.Ditutup'),
                'beasiswa.status'  => DB::raw('periods.status'),
            ]);

        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dateTime('Dibuka')->nullable(false)->change();
            $table->dateTime('Ditutup')->nullable(false)->change();
            $table->unsignedInteger('id_period')->nullable()->change();
        });
    }
};
