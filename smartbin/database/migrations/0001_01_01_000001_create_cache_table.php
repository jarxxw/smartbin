<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tong_user', function (Blueprint $table) {
            $table->string('user_id', 50)->change(); // ubah jadi VARCHAR
        });
    }

    public function down(): void
    {
        Schema::table('tong_user', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change(); // rollback ke integer
        });
    }
};
