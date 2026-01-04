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
        Schema::create('sampahs', function (Blueprint $table) {
            $table->id(); // Ini akan menjadi id_sampah
            $table->foreignId('id_warga')->constrained(table: 'wargas', column: 'id_warga');
            $table->foreignId('id_lokasi')->constrained(table: 'lokasis', column: 'id_lokasi');
            $table->string('jenis_sampah');
            $table->enum('status', ['belum diangkut', 'sudah diangkut'])->default('belum diangkut');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sampahs');
    }
};
