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
        // Node 1: Sanitasi nomor WA & merge request
        // 1. Tahap Validasi Data & Persiapan (Memastikan semua input sesuai aturan)
        // Format nomor WA agar selalu menggunakan +628... dan hapus karakter selain angka & +
        $nomor_wa = $request->input('nomor_wa');
        $nomor_wa = preg_replace('/[^0-9+]/', '', (string) $nomor_wa); // Hapus spasi, strip, dll

        // Ubah awalan menjadi +62 jika diawali 0 atau 62
        if (str_starts_with($nomor_wa, '0')) {
            $nomor_wa = '+62' . substr($nomor_wa, 1);
        } elseif (str_starts_with($nomor_wa, '62')) {
            $nomor_wa = '+' . $nomor_wa;
        } elseif (!str_starts_with($nomor_wa, '+62')) {
            $nomor_wa = '+62' . $nomor_wa; // Paksa +62 jika format aneh
        }

        // Update request agar validasi menggunakan nomor yang sudah bersih
        $request->merge(['nomor_wa' => $nomor_wa]);

        // Node 2: Validasi input data nasabah & berkas
        // Validasi dengan pesan error custom bahasa Indonesia
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_wa' => ['required', 'string', 'regex:/^\+628[0-9]{6,13}$/'], // Validasi ketat format WA +628...
            'nik' => 'required|string|min:16|max:16', // Validasi NIK 16 digit
            'alamat' => 'required|string',
            // Perbaikan: Tambahkan webp, heic, bmp agar gambar hasil kompresi tidak error
            'foto_ktp' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120', // Max 5MB
            'foto_barang_1' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'foto_barang_2' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'foto_barang_3' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'deskripsi' => 'required|string',
        ], [
            'nomor_wa.regex' => 'Nomor WhatsApp harus diawali +628 dan hanya berisi angka (contoh: +6281234567890).',
            'foto_ktp.mimes' => 'Format KTP harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_1.mimes' => 'Format Foto Barang 1 harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_2.mimes' => 'Format Foto Barang 2 harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_3.mimes' => 'Format Foto Barang 3 harus gambar (jpeg, png, jpg, webp).',
        ]);

        // Node 3: Memulai DB Transaction & Cek database pengguna
        // 2. Menggunakan Database Transaction agar data aman (jika satu gagal, semua batal)
        return DB::transaction(function () use ($request) {
            // 3. LOGIC MAGIC REGISTRATION: Cek apakah user sudah punya akun?
            // Menggunakan array ['nomor_wa' => ...] untuk menghindari bug parser IDE (PHP0417)
            $pengguna = Pengguna::where(['nomor_wa' => $request->input('nomor_wa')])->first();
            $pinBaru = null;

            // Node 4: Kondisi Percabangan Akun (IF)
            if (!$pengguna) {

                // Node 5: Pembuatan Akun Otomatis (Plain text password dari 6 digit NIK) terakhir
                // Jika belum ada, buatkan akun otomatis mengunakan 6 Digit Terakhir NIK sebagai Password
                $passwordNik = substr($request->input('nik'), -6); // Ambil 6 digit terakhir

                $pengguna = Pengguna::create([
                    'nama_lengkap' => $request->input('nama_lengkap'),
                    'nomor_wa' => $request->input('nomor_wa'),
                    'password' => Hash::make($passwordNik), // 6 Digit terakhir NIK (Hashed)
                    'peran' => 'nasabah',
                ]);
            }

            // Node 6: Proses upload berkas digital-fisik ke storage public         
            // 4. Proses Upload Foto (Simpan ke folder storage/app/public)
            $pathKtp = $request->file('foto_ktp')->store('surat-identitas', 'public');
            $pathBarang1 = $request->file('foto_barang_1')->store('foto-barang', 'public');
            $pathBarang2 = $request->file('foto_barang_2')->store('foto-barang', 'public');
            $pathBarang3 = $request->file('foto_barang_3')->store('foto-barang', 'public');

            // Node 7: Penyimpanan entitas PengajuanGadai
            // 5. Simpan Data Pengajuan Gadai
            $kodeBooking = 'ZC-' . strtoupper(Str::random(6)); // Contoh: ZC-A1B2C3

            $pengajuan = PengajuanGadai::create([
                'id_pengguna' => $pengguna->id,
                'kode_booking' => $kodeBooking,
                'alamat' => $request->input('alamat'),
                'foto_ktp' => $pathKtp,
                'foto_barang_1' => $pathBarang1,
                'foto_barang_2' => $pathBarang2,
                'foto_barang_3' => $pathBarang3,
                'deskripsi_barang' => $request->input('deskripsi'),
                'status' => 'menunggu',
            ]);

            // Node 8: Otomasi trigger notifikasi WhatsApp & alokasi session sukses
            // 6. KIRIM WA OTOMATIS (PIN & Booking)
            $waService = new LayananWhatsApp();
            $waService->kirimPesanPendaftaran(
                $request->input('nomor_wa'),
                $pengguna->nama_lengkap,
                $kodeBooking,
                'pinBaru' // Tetap kirim NIK sebagai password
            );

            // Simpan ke Session Permanen (bukan flash) agar tetap ada walau di-refresh
            $suksesInfo = [
                'booking' => $kodeBooking,
                'nama' => $pengguna->nama_lengkap,
                'password' => substr($request->input('nik'), -6), // Tampilkan 6 digit terakhir NIK
                'waktu' => now()->format('d M Y H:i')
            ];
            session()->put('gadai_sukses_info', $suksesInfo);

            // Node 9: Kondisi Percabangan Request AJAX / JSON (IF)
            // Perbaikan: Kembalikan JSON jika request dari AJAX (mencegah reload halaman)
            if ($request->ajax() || $request->wantsJson()) {

                // Node 10: Return Response JSON AJAX
                return response()->json([
                    'success' => true,
                    'message' => 'Pengajuan Gadai Berhasil Dikirim!',
                    'data' => $suksesInfo
                ]);
            }

            // Node 11: Kondisi Percabangan Peran Nasabah Terautentikasi (IF)
            // Jika user sudah login (misalnya mengajukan dari dashboard nasabah), kembalikan ke halaman barang gadai
            if (auth()->check() && auth()->user()->peran === 'nasabah') {
                return redirect()->route('user.barang')->with('success', 'Pengajuan Gadai Berhasil Dikirim!');
            }

            // Node 13: Pengalihan ke In-Page Notification Halaman Utama (Default Home)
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
