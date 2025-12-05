<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengguna_id');
            $table->unsignedBigInteger('tong_id');
            $table->timestamps();

            $table->foreign('pengguna_id')->references('id')->on('pengguna')->onDelete('cascade');
            $table->foreign('tong_id')->references('id')->on('containers')->onDelete('cascade');
            $table->dropColumn('wilayah');
             $table->dropColumn('kecamatan');
        });

    }

    public function down(): void
    {
         Schema::table('penugasans', function (Blueprint $table) {
        $table->string('wilayah')->nullable();
        $table->string('kecamatan')->nullable();
    });
        
    }
};
