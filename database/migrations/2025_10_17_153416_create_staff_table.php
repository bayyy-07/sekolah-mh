<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');                // nama lengkap
            $table->string('position');            // jabatan (Guru, Kepala Sekolah, TU, dll)
            $table->string('photo')->nullable();   // foto profil
            $table->text('bio')->nullable();       // keterangan atau biodata singkat
            $table->string('email')->nullable();   // email opsional
            $table->string('phone')->nullable();   // nomor HP opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
