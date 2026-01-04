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
        Schema::create('historis', function (Blueprint $table) {
            $table->id(); // Ini akan menjadi id_histori
            $table->foreignId('id_sampah')->constrained('sampahs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users'); // Merujuk ke tabel 'users' bawaan Laravel/Filament
            $table->date('tgl_pengangkutan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historis');
    }
};
