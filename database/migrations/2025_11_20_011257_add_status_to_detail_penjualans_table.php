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
        // Column 'Status' already exists from create migration, skipping to avoid duplicate
        // Schema::table('detail_penjualans', function (Blueprint $table) {
        //     $table->string('status')->default('lunas')->after('Subtotal');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            //
        });
    }
};
