<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\PengajuanGadai;
use App\Services\LayananWhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * GadaiController
 * Menangani semua alur pengajuan gadai dari sisi Nasabah.
 * Termasuk fitur "Magic Registration" (pendaftaran akun otomatis).
 */
class GadaiController extends Controller
{
    /**
     * Menampilkan form pengajuan gadai.
     */
    public function buat()
    {
        return view('gadai.form');
    }

    /**
     * Menangani proses pengiriman form (Submit).
     * Di sinilah alur Magic Registration bekerja.
     */
    public function simpan(Request $request)
    {
        // 1. Tahap Validasi Data (Memastikan semua input sesuai aturan)
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_wa'     => 'required|string|max:15',
            'nik'          => 'required|string|min:16|max:16', // Tambahkan validasi NIK
            'alamat'       => 'required|string',
            'foto_ktp'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_barang_1'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_barang_2'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_barang_3'=> 'required|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi'    => 'required|string',
        ]);

        // 2. Menggunakan Database Transaction agar data aman (jika satu gagal, semua batal)
        return DB::transaction(function () use ($request) {
            
            // 3. LOGIC MAGIC REGISTRATION: Cek apakah user sudah punya akun?
            // Kita cari berdasarkan nomor WA.
            $pengguna = Pengguna::where('nomor_wa', $request->nomor_wa)->first();
            $pinBaru = null;

            if (!$pengguna) {
                // Jika belum ada, buatkan akun otomatis mengunakan 6 Digit Terakhir NIK sebagai Password
                $passwordNik = substr($request->nik, -6); // Ambil 6 digit terakhir
                
                $pengguna = Pengguna::create([
                    'nama_lengkap' => $request->nama_lengkap,
                    'nomor_wa'     => $request->nomor_wa,
                    'password'     => Hash::make($passwordNik), // 6 Digit terakhir NIK (Hashed)
                    'peran'        => 'nasabah',
                ]);
            }

            // 4. Proses Upload Foto (Simpan ke folder storage/app/public)
            // Semua foto dikompres di sisi klien (JS) sebelum dikirim ke sini
            $pathKtp = $request->file('foto_ktp')->store('surat-identitas', 'public');
            $pathBarang1 = $request->file('foto_barang_1')->store('foto-barang', 'public');
            $pathBarang2 = $request->file('foto_barang_2')->store('foto-barang', 'public');
            $pathBarang3 = $request->file('foto_barang_3')->store('foto-barang', 'public');

            // 5. Simpan Data Pengajuan Gadai
            $kodeBooking = 'ZC-' . strtoupper(Str::random(6)); // Contoh: ZC-A1B2C3

            $pengajuan = PengajuanGadai::create([
                'id_pengguna'     => $pengguna->id,
                'kode_booking'    => $kodeBooking,
                'alamat'          => $request->alamat,
                'foto_ktp'        => $pathKtp,
                'foto_barang_1'   => $pathBarang1,
                'foto_barang_2'   => $pathBarang2,
                'foto_barang_3'   => $pathBarang3,
                'deskripsi_barang'=> $request->deskripsi,
                'status'          => 'menunggu',
            ]);

            // 6. KIRIM WA OTOMATIS (PIN & Booking)
            $waService = new LayananWhatsApp();
            $waService->kirimPesanPendaftaran(
                $request->nomor_wa, 
                $pengguna->nama_lengkap, 
                $kodeBooking, 
                'pinBaru' // Tetap kirim NIK sebagai password
            );

            // Simpan ke Session Permanen (bukan flash) agar tetap ada walau di-refresh
            session()->put('gadai_sukses_info', [
                'booking'  => $kodeBooking,
                'nama'     => $pengguna->nama_lengkap,
                'password' => substr($request->nik, -6), // Tampilkan 6 digit terakhir NIK
                'waktu'    => now()->format('d M Y H:i')
            ]);

            return redirect()->route('home')->with('success', 'Pengajuan Gadai Berhasil Dikirim!');
        });
    }

    /**
     * Menghapus notifikasi sukses (bisa dipanggil jika user ingin ajukan lagi)
     */
    public function hapusNotif()
    {
        session()->forget('gadai_sukses_info');
        return back();
    }
}
