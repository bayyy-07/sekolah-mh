<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdb_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ppdb_user_id')->index();

            
            $table->string('kk')->nullable();        // Kartu Keluarga
            $table->string('rapor')->nullable();     // Rapor (pdf/jpg)
            $table->string('pas_foto')->nullable();  // Pas Foto
            $table->string('lainnya')->nullable();   // optional

            $table->timestamps();

            $table->foreign('ppdb_user_id')->references('id')->on('ppdb_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_files');
    }
};
