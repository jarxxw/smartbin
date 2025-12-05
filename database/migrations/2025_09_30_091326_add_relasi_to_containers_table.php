<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('containers', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kecamatan')->nullable()->after('kode');
            $table->unsignedBigInteger('id_kelurahan')->nullable()->after('id_kecamatan');

            // Relasi ke tabel kecamatan & kelurahan
            $table->foreign('id_kecamatan')->references('id_kecamatan')->on('kecamatans')->onDelete('cascade');
            $table->foreign('id_kelurahan')->references('id_kelurahan')->on('kelurahans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('containers', function (Blueprint $table) {
            $table->dropForeign(['id_kecamatan']);
            $table->dropForeign(['id_kelurahan']);
            $table->dropColumn(['id_kecamatan', 'id_kelurahan']);
        });
    }
};
