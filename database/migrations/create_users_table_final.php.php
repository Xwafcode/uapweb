<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. BUAT TABEL USERS (Urutan Rapi)
        Schema::create('users', function (Blueprint $table) {
            $table->id();                           // 1. ID
            $table->uuid('uuid')->unique();         // 2. UUID
            $table->string('name');                 // 3. Name
            $table->string('email')->unique();      // 4. Email (Pastikan disini!)
            $table->string('password');             // 5. Password (Pastikan disini!)
            $table->string('role')->default('user'); // 6. Role
            $table->string('slug')->nullable();     // 7. Slug

            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. TABEL PENDUKUNG (Jangan Dihapus)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
