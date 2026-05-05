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
            $table->id();
            $table->bigInteger('nis');
            $table->string('nama');
            $table->string('kelas');
            $table->enum('jk', ['Laki-Laki', 'Perempuan']);
            $table->timestamps();
        });

         Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('nog');
            $table->string('nama');
            $table->string('mapel');
            $table->enum('jk', ['Laki-Laki', 'Perempuan']);
            $table->enum('stats', ['Guru Tetap Yayasan', 'Guru Tidak Tetap']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('gurus');
    }
};
