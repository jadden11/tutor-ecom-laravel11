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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Relasi ke tabel products
            // Kita gunakan kolom product_id (relasi) dan menyimpan name & price saat itu (untuk histori)
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');

            // Data yang harus dicatat dari produk saat order dibuat
            $table->string('product_name');
            $table->integer('price_per_unit'); // Harga produk saat order dibuat
            $table->integer('quantity');       // Jumlah produk yang dibeli
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
