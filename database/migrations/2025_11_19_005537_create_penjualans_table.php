<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->string('PenjualanID')->primary();
            $table->string('PelangganID')->nullable();
            $table->string('JumlahProduk');
            $table->date('TanggalPenjualan');
            $table->decimal('Diskon');
            $table->decimal('TotalHarga', 15, 2)->default(0);
            $table->enum('Status', ['belum lunas', 'lunas'])->default('belum lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualans');
        Schema::dropIfExists('penjualans');
    }
};
