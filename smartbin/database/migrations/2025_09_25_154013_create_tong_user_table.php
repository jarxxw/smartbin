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
        Schema::create('tong_user', function (Blueprint $table) {
            $table->id();
            
            // relasi ke tabel users
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // relasi ke tabel tongs
            $table->unsignedBigInteger('tong_id');
            $table->foreign('tong_id')->references('id')->on('tongs')->onDelete('cascade');

            // tambahan field khusus
            $table->string('id_tong');       // ID unik tong (jika berbeda dari tong_id)
            $table->string('alamat_tong');   // alamat tong

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tong_user');
    }
};
