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
     * Mengirim pesan link reset password/PIN ke WhatsApp nasabah.
     * 
     * [KOMENTAR INDO]
     * Method ini digunakan untuk mengirim notifikasi instruksi reset PIN 
     * langsung ke nomor WhatsApp nasabah yang melakukan request lupa PIN.
     */
    public function kirimPesanReset($nomor, $nama, $link)
    {
        $pesan = "Halo *{$nama}*!\n\n";
        $pesan .= "Kami menerima permintaan untuk mereset PIN Zay Cell Anda.\n";
        $pesan .= "Silakan klik link berikut untuk mereset PIN Anda:\n";
        $pesan .= "{$link}\n\n";
        $pesan .= "Jika Anda tidak meminta ini, abaikan pesan ini.\n";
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
