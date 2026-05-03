<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model PesanGadai.
 * Merepresentasikan tabel 'pesan_gadai' yang menyimpan riwayat
 * percakapan (live chat) antara Admin dan Nasabah per pengajuan gadai.
 * Digunakan sebagai bukti legal tawar-menawar harga.
 */
class PesanGadai extends Model
{
    // Nama tabel kustom sesuai konvensi Bahasa Indonesia
    protected $table = 'pesan_gadai';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * id_pengajuan: Merujuk ke pengajuan gadai mana pesan ini milik
     * id_pengirim: ID pengguna yang mengirim pesan
     * isi_pesan: Konten teks pesan
     * peran_pengirim: 'admin' atau 'nasabah'
     * is_baca: Apakah pesan sudah dibaca oleh penerima (untuk notifikasi)
     */
    protected $fillable = [
        'id_pengajuan',
        'id_pengirim',
        'isi_pesan',
        'file_gambar',
        'peran_pengirim',
        'is_baca',
    ];

    /**
     * Casting tipe data otomatis.
     * is_baca dicast ke boolean agar mudah dicek (true/false).
     */
    protected $casts = [
        'is_baca' => 'boolean',
    ];

    /**
     * Relasi: Pesan ini milik satu pengajuan gadai.
     * Alur: Many to One (Banyak Pesan → Satu Pengajuan).
     */
    public function pengajuan()
    {
        return $this->belongsTo(PengajuanGadai::class, 'id_pengajuan');
    }

    /**
     * Relasi: Pesan ini dikirim oleh satu pengguna.
     * Alur: Many to One (Banyak Pesan → Satu Pengirim).
     */
    public function pengirim()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengirim');
    }
}
