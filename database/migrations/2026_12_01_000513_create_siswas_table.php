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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('nama');
            $table->string('kelas');
            $table->string('jurusan');
            $table->enum('jenis_kelamin', ['Pria', 'Wanita']);
            $table->string('nomor_telepon')->ungiique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
