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
        Schema::create('pesan_gadai', function (Blueprint $table) {
            $table->id();
            // Relasi ke pengajuan_gadai
            $table->foreignId('id_pengajuan')->constrained('pengajuan_gadai')->onDelete('cascade');
            // Relasi ke pengirim (pengguna)
            $table->foreignId('id_pengirim')->constrained('pengguna')->onDelete('cascade');
            
            $table->text('isi_pesan');
            $table->enum('peran_pengirim', ['admin', 'nasabah']); // Membedakan siapa yang kirim
            
            $table->timestamps();
            
            // Komentar Tabel
            // id_pengajuan: Merujuk ke pengajuan mana pesan ini dikirim
            // id_pengirim: Siapa yang mengirim (Admin / Nasabah)
            // isi_pesan: Konten tawar-menawar
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan_gadai');
    }
};
