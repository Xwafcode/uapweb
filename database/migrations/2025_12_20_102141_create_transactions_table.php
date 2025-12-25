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
        // 1. TABEL UTAMA (Nota Transaksi)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // --- KOLOM YANG ERROR TADI ---
            $table->string('invoice_code')->unique();
            // -----------------------------

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('total_price');

            // Kolom pelengkap (agar tidak error saat checkout)
            $table->text('address')->nullable();
            $table->string('courier')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('status')->default('PAID');

            $table->timestamps();
        });

        // 2. TABEL DETAIL (Daftar Barang yang dibeli)
        // Kita buat disini sekalian agar Anda tidak perlu bikin file baru
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            // Hubungkan ke tabel transactions
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            // Hubungkan ke tabel products
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            $table->integer('quantity');
            $table->integer('price_at_transaction'); // Harga saat beli (takut harga berubah nanti)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus detail dulu baru headernya (urutan penting)
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transactions');
    }
};
