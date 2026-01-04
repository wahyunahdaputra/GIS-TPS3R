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
        Schema::table('wargas', function (Blueprint $table) {
            // Tambahkan kolom 'gambar', bisa null jika tidak semua warga punya gambar
            $table->string('gambar')->nullable()->after('no_hp'); // Sesuaikan 'after' jika perlu
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            // Hapus kolom jika migration di-rollback
            $table->dropColumn('gambar');
        });
    }
};