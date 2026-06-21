<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi untuk menciptakan tabel 'pengguna' dan tabel pendukung keamanan.
 * Tabel ini menggantikan tabel 'users' bawaan Laravel agar sesuai dengan
 * standar penamaan Bahasa Indonesia di sistem Zay Cell.
 */
return new class extends Migration {
    /**
     * Jalankan migrasi untuk membuat tabel.
     */
    public function up(): void
    {
        // Menciptakan tabel 'pengguna' untuk menyimpan data nasabah dan admin
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id(); // Primary key unik untuk setiap pengguna
            $table->string('nama_lengkap'); // Nama lengkap sesuai identitas KTP
            $table->string('nomor_wa')->unique(); // Nomor WhatsApp yang digunakan sebagai USERNAME login
            $table->string('password'); // Menyimpan PIN 6 digit yang sudah diacak dan di-hash (Bcrypt)
            $table->enum('peran', ['admin', 'nasabah'])->default('nasabah'); // Membedakan akses antara petugas toko dan pelanggan
            $table->rememberToken(); // Token untuk fitur 'Remember Me' saat login
            $table->timestamps(); // Mencatat waktu pendaftaran dan perubahan data
        });

        // Tabel untuk menangani token reset password (jika diperlukan di masa depan)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Tabel untuk mengelola sesi login yang aktif
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // Relasi ke ID pengguna
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
