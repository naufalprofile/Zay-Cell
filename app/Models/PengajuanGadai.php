<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model PengajuanGadai.
 * Mewakili tabel 'pengajuan_gadai' yang menyimpan rincian barang,
 * nominal pinjaman, dan status transaksi gadai nasabah.
 */
class PengajuanGadai extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     */
    protected $table = 'pengajuan_gadai';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * Fokus pada data identitas barang, foto, dan status keuangan.
     */
    protected $fillable = [
        'id_pengguna',
        'kode_booking',
        'alamat',
        'foto_ktp',
        'foto_barang_1',
        'foto_barang_2',
        'foto_barang_3',
        'deskripsi_barang',
        'nominal_pinjaman',
        'persentase_bunga',
        'tanggal_jatuh_tempo',
        'status',
        'typing_nasabah_at',
        'typing_admin_at',
    ];

    /**
     * Menangani pengecoran tipe data (Casting).
     * tanggal_jatuh_tempo: Diubah menjadi objek tanggal agar mudah diolah.
     * nominal_pinjaman: Dipastikan bertipe decimal/float untuk perhitungan.
     */
    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
        'nominal_pinjaman' => 'decimal:2',
        'typing_nasabah_at' => 'datetime',
        'typing_admin_at' => 'datetime',
    ];

    /**
     * Relasi: Sebuah pengajuan gadai dimiliki oleh satu pengguna (nasabah).
     * Alur: Many to One (Banyak Pengajuan → Satu Pemilik).
     */
    public function pemilik()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    /**
     * Relasi: Satu pengajuan gadai memiliki banyak pesan chat.
     * Digunakan untuk menghitung jumlah pesan belum dibaca (notifikasi).
     * Alur: One to Many (Satu Pengajuan → Banyak Pesan).
     */
    public function pesanGadai()
    {
        return $this->hasMany(PesanGadai::class, 'id_pengajuan');
    }
}
