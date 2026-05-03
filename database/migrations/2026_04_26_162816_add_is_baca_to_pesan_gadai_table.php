<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Menambahkan kolom 'is_baca' ke tabel 'pesan_gadai'.
 * Kolom ini digunakan untuk fitur notifikasi pesan belum dibaca
 * di Live Chat dashboard Admin dan Nasabah.
 */
return new class extends Migration
{
    /**
     * Jalankan migrasi: tambah kolom is_baca.
     */
    public function up(): void
    {
        Schema::table('pesan_gadai', function (Blueprint $table) {
            // Status baca pesan: false = belum dibaca, true = sudah dibaca
            $table->boolean('is_baca')->default(false)->after('peran_pengirim');
        });
    }

    /**
     * Batalkan migrasi: hapus kolom is_baca.
     */
    public function down(): void
    {
        Schema::table('pesan_gadai', function (Blueprint $table) {
            $table->dropColumn('is_baca');
        });
    }
};
