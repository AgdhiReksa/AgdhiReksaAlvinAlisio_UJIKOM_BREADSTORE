<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_penjualans', function (Blueprint $table) {
            $table->id('DetailID');
            $table->string('PenjualanID');
            $table->string('ProdukID');
            $table->integer('JumlahProduk');
            $table->decimal('SubTotal', 15, 2);
            $table->enum('Status', ['belum lunas', 'lunas'])->default('belum lunas');
            $table->timestamps();

            // Foreign key
            $table->foreign('PenjualanID')
                ->references('PenjualanID')
                ->on('penjualans')
                ->onDelete('cascade'); // Ini penting
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualans');
    }
};
