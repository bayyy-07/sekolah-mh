<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdb_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ppdb_user_id')->unique();
            $table->string('nama_lengkap');
            $table->string('nisn')->nullable();
            $table->enum('biodata_status', ['pending','approved','rejected'])->default('pending');
            $table->enum('berkas_status', ['pending','approved','rejected'])->default('pending');
            $table->enum('final_status', ['pending','approved','rejected'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('ppdb_user_id')->references('id')->on('ppdb_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_status');
    }
};
