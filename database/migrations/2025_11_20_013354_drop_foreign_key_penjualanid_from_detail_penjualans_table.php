<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop foreign key jika ada
        Schema::table('detail_penjualans', function (Blueprint $table) {
            // Cek apakah foreign key ada sebelum dihapus
            $table->dropForeign(['PenjualanID']); // Hapus jika ada
        });

        // Tambahkan foreign key yang baru
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->foreign('PenjualanID')->references('PenjualanID')->on('penjualans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Hapus foreign key jika rollback
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->dropForeign(['PenjualanID']);
        });
    }
};
