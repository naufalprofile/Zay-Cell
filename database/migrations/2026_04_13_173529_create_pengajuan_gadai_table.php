<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi untuk menciptakan tabel 'pengajuan_gadai'.
 * Tabel ini mendokumentasikan setiap barang yang diajukan oleh nasabah
 * serta status proses gadainya dari awal sampai akhir.
 */
return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('pengajuan_gadai', function (Blueprint $table) {
            $table->id(); // Primary key unik transaksi gadai
            
            // Relasi ke tabel pengguna (siapa pemilik barang ini)
            // Menggunakan id_pengguna sesuai permintaan struktur database
            $table->foreignId('id_pengguna')->constrained('pengguna')->onDelete('cascade');
            
            $table->string('kode_booking')->unique(); // Kode transaksi otomatis (Contoh: ZC-202404-001)
            $table->string('foto_ktp'); // Lokasi penyimpanan foto KTP nasabah
            $table->string('foto_barang_1'); // Foto utama barang gadai
            $table->string('foto_barang_2')->nullable(); // Foto tambahan (tampak samping)
            $table->string('foto_barang_3')->nullable(); // Foto tambahan (kelengkapan)
            $table->text('deskripsi_barang'); // Penjelasan detail kondisi fisik barang
            
            // Kolom Finansial (Diisi oleh Admin saat tahap pencairan/negosiasi)
            $table->decimal('nominal_pinjaman', 15, 2)->nullable(); // Jumlah uang yang dipinjamkan
            $table->integer('persentase_bunga')->nullable(); // Persentase bunga (10%, 12%, atau 15%)
            $table->date('tanggal_jatuh_tempo')->nullable(); // Batas waktu penebusan barang
            
            // Status alur kerja sistem gadai
            $table->enum('status', [
                'menunggu',   // Baru diajukan oleh nasabah
                'negosiasi',  // Sedang dalam tahap tawar menawar/cek fisik
                'aktif',      // Pinjaman cair, barang dititipkan
                'lunas',      // Sudah ditebus oleh nasabah
                'terlelang'   // Nasabah gagal bayar, barang menjadi milik toko
            ])->default('menunggu');

            $table->timestamps(); // Mencatat kapan pengajuan dibuat dan diperbarui
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_gadai');
    }
};
