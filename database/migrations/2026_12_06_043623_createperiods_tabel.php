<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periods', function (Blueprint $table) {
            $table->increments('id'); 
            $table->string('Nama', 255);
            $table->dateTime('Dibuka');
            $table->dateTime('Ditutup');
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periods');
    }
};
