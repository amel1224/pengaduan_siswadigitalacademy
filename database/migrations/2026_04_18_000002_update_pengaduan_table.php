<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->string('lokasi')->nullable()->after('judul');
            $table->text('keterangan_masalah')->nullable()->after('lokasi');
            $table->text('detail_laporan')->nullable()->after('keterangan_masalah');
            $table->string('foto')->nullable()->after('detail_laporan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropColumn(['lokasi', 'keterangan_masalah', 'detail_laporan', 'foto']);
        });
    }
};
