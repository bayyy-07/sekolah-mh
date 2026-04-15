<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdb_biodata', function (Blueprint $table) {
            $table->id();

            // Relasi ke user PPDB
            $table->unsignedBigInteger('ppdb_user_id');
            $table->foreign('ppdb_user_id')->references('id')->on('ppdb_users')->onDelete('cascade');

            // Biodata
            $table->string('nama_lengkap');
            $table->enum('gender', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('nisn')->nullable();
            $table->string('tahun_lulus')->nullable();

            // Alamat lengkap
            $table->string('alamat')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();

            // Data tambahan
            $table->string('telepon')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('no_kk')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_biodata');
    }
};
