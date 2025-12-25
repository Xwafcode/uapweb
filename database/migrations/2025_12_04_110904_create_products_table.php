<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // --- KOLOM TAMBAHAN PENTING ---
            $table->uuid('uuid')->unique();       // Agar support UUID
            $table->string('slug')->nullable();   // Agar support Slug URL
            $table->string('image_path')->nullable(); // Agar bisa simpan foto
            // ------------------------------

            $table->string('name');
            $table->integer('price');
            $table->integer('stock');
            $table->string('category');
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
