<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            // Milik User Siapa?
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Produk Apa?
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            // Berapa Banyak?
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
