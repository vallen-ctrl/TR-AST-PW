<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->string('Penyelenggara')->nullable()->after('Nama');
            $table->string('Lokasi')->default('Dalam Negeri')->after('Jenjang');
            $table->unsignedInteger('MinSemester')->default(1)->after('Lokasi');
        });
    }

    public function down(): void
    {
        Schema::table('beasiswa', function (Blueprint $table) {
            $table->dropColumn(['Penyelenggara', 'Lokasi', 'MinSemester']);
        });
    }
};
