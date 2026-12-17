<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Pesan_masuk', function (Blueprint $table) {
            $table->string('provinsi', 120)->nullable()->after('email');
            $table->string('kota', 120)->nullable()->after('provinsi');
        });
    }

    public function down(): void
    {
        Schema::table('Pesan_masuk', function (Blueprint $table) {
            $table->dropColumn(['provinsi', 'kota']);
        });
    }
};
