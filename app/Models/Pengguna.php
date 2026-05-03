<?php

namespace App\Models;

// Mengimpor kelas dasar autentikasi Laravel agar model ini bisa digunakan untuk login
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Model Pengguna.
 * Merepresentasikan tabel 'pengguna' di database.
 * Digunakan untuk mengelola data nasabah dan admin serta proses login.
 */
class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Menghubungkan model ini secara eksplisit ke tabel 'pengguna'.
     */
    protected $table = 'pengguna';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * nama_lengkap: Nama asli sesuai identitas.
     * nomor_wa: Nomor WhatsApp aktif (sebagai username).
     * password: PIN 6 digit yang di-hash.
     * peran: Level akses (admin atau nasabah).
     */
    protected $fillable = [
        'nama_lengkap',
        'nomor_wa',
        'password',
        'peran',
    ];

    /**
     * Atribut yang harus disembunyikan saat data diubah ke format JSON/Array.
     * Sangat penting untuk menjaga keamanan PIN dan token.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Memberitahu Laravel kolom mana yang digunakan sebagai password.
     * Menggunakan kolom 'password' yang berisi PIN 6 digit.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Relasi: Seorang pengguna bisa memiliki banyak pengajuan gadai.
     * Alur: One to Many (Satu ke Banyak).
     */
    public function pengajuanGadai()
    {
        return $this->hasMany(PengajuanGadai::class, 'id_pengguna');
    }

    /**
     * Fungsi pembantu untuk mengecek apakah pengguna adalah Admin.
     * Memudahkan pengecekan hak akses di seluruh aplikasi.
     */
    public function apakahAdmin(): bool
    {
        return $this->peran === 'admin';
    }
}
