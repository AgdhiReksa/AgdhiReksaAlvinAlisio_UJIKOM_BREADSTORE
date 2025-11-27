<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->string('ProdukID')->primary(); // ID produk otomatis
            $table->string('NamaProduk');
            $table->decimal('Harga', 10, 2);
            $table->integer('Stok');
            $table->timestamps(); // Untuk kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
