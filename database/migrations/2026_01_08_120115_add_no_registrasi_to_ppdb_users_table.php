<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
   public function up(): void
{
    Schema::table('ppdb_users', function (Blueprint $table) {
        $table->string('no_registrasi')->unique()->nullable()->after('id');
    });
}

public function down(): void
{
    Schema::table('ppdb_users', function (Blueprint $table) {
        $table->dropColumn('no_registrasi');
    });
}

};
