<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('settingakuns', function (Blueprint $table) {
            $table->id();
            $table->string('setting_akun_aktif')->nullable();
            $table->json('aktifitas_harian')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settingakuns');
    }
};
