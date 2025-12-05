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
            Schema::create('pengguna', function (Blueprint $table) {
                $table->id(); // kolom id auto increment
                $table->string('id_pengguna', 20)->unique();
                $table->string('nama', 50);
                $table->string('password', 150);
                $table->string('no_hp', 18);
                  // Tambahan kolom id_kecamatan dan id_kelurahan
                //$table->unsignedBigInteger('id_kecamatan')->nullable();
                //$table->unsignedBigInteger('id_kelurahan')->nullable();
                $table->text('alamat');
                $table->string('status', 20)->default('Aktif'); // Kolom status di bawah alamat
                $table->timestamps();
            });
        }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
