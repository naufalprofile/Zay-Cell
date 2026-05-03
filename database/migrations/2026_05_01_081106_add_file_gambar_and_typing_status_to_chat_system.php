<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom foto pada pesan dan status mengetik pada pengajuan.
     */
    public function up(): void
    {
        // 1. Tambah kolom file_gambar ke tabel pesan_gadai
        Schema::table('pesan_gadai', function (Blueprint $table) {
            $table->string('file_gambar')->nullable()->after('isi_pesan');
        });

        // 2. Tambah kolom status mengetik ke tabel pengajuan_gadai
        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            $table->timestamp('typing_nasabah_at')->nullable();
            $table->timestamp('typing_admin_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesan_gadai', function (Blueprint $table) {
            $table->dropColumn('file_gambar');
        });

        Schema::table('pengajuan_gadai', function (Blueprint $table) {
            $table->dropColumn(['typing_nasabah_at', 'typing_admin_at']);
        });
    }
};
