<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasipribadis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('pendidikan_pertama')->nullable();
            $table->string('pendidikan_kedua')->nullable();
            $table->string('pendidikan_ketiga')->nullable();
            $table->string('domisili_wilayah')->nullable();
            $table->string('domisili_negara')->nullable();
            $table->text('ringkasan_profile')->nullable();
            $table->string('skill')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasipribadis');
    }
};
