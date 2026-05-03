<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * LayananWhatsApp
 * Class ini bertanggung jawab untuk mengirimkan pesan ke nasabah
 * menggunakan API WhatsApp Gateway (misal: Fonnte).
 */
class LayananWhatsApp
{
    /**
     * Mengirim pesan notifikasi Magic Registration.
     * 
     * @param string $nomor Nomor WA tujuan
     * @param string $nama Nama nasabah
     * @param string $booking Kode booking pengajuan
     * @param string|null $pin PIN login (hanya jika pendaftaran baru)
     */
    public function kirimPesanPendaftaran($nomor, $nama, $booking, $pin = null)
    {
        $pesan = "Halo *{$nama}*!\n\n";
        $pesan .= "Pengajuan gadai Anda ({$booking}) telah kami terima.\n";
        
        if ($pin) {
            $pesan .= "Akun Anda telah dibuat otomatis.\n";
            $pesan .= "Username: {$nomor}\n";
            $pesan .= "PIN Login: *{$pin}*\n\n";
        }

        $pesan .= "Admin kami akan segera menghubungi Anda untuk taksiran harga. Simpan PIN Anda baik-baik!\n";
        $pesan .= "-- Zay Cell Pawn System --";

        return $this->kirim($nomor, $pesan);
    }

    /**
     * Fungsi internal untuk mengeksekusi request ke pihak ketiga.
     */
    protected function kirim($nomor, $pesan)
    {
        // Contoh implementasi untuk Fonnte
        // return Http::withHeaders([
        //     'Authorization' => env('FONNTE_TOKEN'),
        // ])->post('https://api.fonnte.com/send', [
        //     'target' => $nomor,
        //     'message' => $pesan,
        // ]);

        // Untuk sementara kita biarkan mengembalikan true agar logic tidak terhambat
        \Log::info("WhatsApp Terkirim ke {$nomor}: {$pesan}");
        return true;
    }
}
