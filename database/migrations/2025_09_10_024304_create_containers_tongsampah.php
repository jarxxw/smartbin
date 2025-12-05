<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();         // kode unik tiap alat
            $table->string('lokasi')->nullable();     // nama/lokasi manual
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('kapasitas')->default(0); // kapasitas liter
            $table->decimal('persen', 5, 2)->default(0); // hasil sensor %
            $table->enum('status', ['Kosong', 'Berisi', 'Hampir Penuh', 'Penuh'])->default('Kosong');
            $table->timestamp('update_waktu')->nullable(); // update terakhir
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
