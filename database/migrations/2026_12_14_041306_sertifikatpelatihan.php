<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikatpelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_kegiatan'); // workshop | pelatihan | seminar
            $table->string('nama_file');
            $table->string('nama_mata_kuliah');
            $table->string('file_sertifikat');
            $table->date('tanggal_diselenggarakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikatpelatihans');
    }
};
