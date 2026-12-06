<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu beasiswa kini memiliki banyak periode.
        Schema::table('periods', function (Blueprint $table) {
            $table->unsignedInteger('id_beasiswa')->nullable()->after('id');
            $table->foreign('id_beasiswa')
                ->references('id')
                ->on('beasiswa')
                ->cascadeOnDelete();
        });

        // Pindahkan relasi lama (beasiswa.id_period) ke periods.id_beasiswa.
        // Satu periode lama bisa dipakai beberapa beasiswa, jadi periode
        // diduplikasi agar tiap beasiswa punya baris periodenya sendiri.
        foreach (DB::table('beasiswa')->whereNotNull('id_period')->get() as $row) {
            $period = DB::table('periods')->where('id', $row->id_period)->first();

            if (! $period) {
                continue;
            }

            $exists = DB::table('periods')
                ->where('id_beasiswa', $row->id)
                ->where('Dibuka', $period->Dibuka)
                ->where('Ditutup', $period->Ditutup)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('periods')->insert([
                'id_beasiswa' => $row->id,
                'Nama' => $period->Nama,
                'Dibuka' => $period->Dibuka,
                'Ditutup' => $period->Ditutup,
                'status' => $period->status,
            ]);
        }

        // Sisa periode yang tidak lagi dipakai beasiswa mana pun.
        DB::table('periods')->whereNull('id_beasiswa')->delete();

        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dropForeign(['id_period']);
            $table->dropColumn('id_period');
        });

        Schema::table('periods', function (Blueprint $table) {
            $table->unsignedInteger('id_beasiswa')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->unsignedInteger('id_period')->nullable()->after('id');
        });

        foreach (DB::table('beasiswa')->get() as $row) {
            $period = DB::table('periods')
                ->where('id_beasiswa', $row->id)
                ->orderBy('Dibuka')
                ->first();

            if ($period) {
                DB::table('beasiswa')->where('id', $row->id)->update([
                    'id_period' => $period->id,
                ]);
            }
        }

        Schema::table('beasiswa', function (Blueprint $table) {
            $table->foreign('id_period')
                ->references('id')
                ->on('periods')
                ->restrictOnDelete();
        });

        Schema::table('periods', function (Blueprint $table) {
            $table->dropForeign(['id_beasiswa']);
            $table->dropColumn('id_beasiswa');
        });
    }
};
