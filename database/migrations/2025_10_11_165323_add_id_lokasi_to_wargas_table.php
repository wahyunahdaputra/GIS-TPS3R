<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('wargas', function (Blueprint $table) {
            // FK harus bisa null jika ada warga yg belum punya lokasi
            $table->unsignedBigInteger('id_lokasi')->nullable()->after('rw'); 

            $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasis')
                ->onDelete('set null'); // Jika lokasi dihapus, id_lokasi di warga jadi null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            //
        });
    }
};
