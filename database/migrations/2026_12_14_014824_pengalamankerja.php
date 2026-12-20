<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('pengalamankerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->string('devisi');
            $table->date('mulai_bekerja');
            $table->date('akhir_bekerja')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengalamankerjas');
    }
};
