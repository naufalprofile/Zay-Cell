<?php

namespace App\Http\Controllers;

use App\Models\PengajuanGadai;
use App\Models\Pengguna;
use App\Services\LayananWhatsApp;
use App\Support\NomorWa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * GadaiController
 * Menangani pengajuan gadai nasabah menggunakan akun yang terdaftar dari form daftar auth.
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
     * Memproses pengajuan gadai baru.
     * Akun nasabah harus berasal dari hasil pendaftaran nasabah (atau user yang sedang login),
     * tidak lagi membuat password dari 6 digit terakhir NIK.
     */
    public function simpan(Request $request)
    {
        $request->merge([
            'nomor_wa' => NomorWa::normalisasi($request->input('nomor_wa')),
        ]);

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nomor_wa'      => NomorWa::rules(),
            'nik'           => 'required|string|min:16|max:16',
            'alamat'        => 'required|string',
            'foto_ktp'      => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'foto_barang_1' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'foto_barang_2' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'foto_barang_3' => 'required|file|mimes:jpeg,png,jpg,webp,heic,bmp|max:5120',
            'deskripsi'     => 'required|string',
        ], [
            'nomor_wa.regex'      => 'Nomor WhatsApp harus diawali +628 dan hanya berisi angka (contoh: +6281234567890).',
            'foto_ktp.mimes'      => 'Format KTP harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_1.mimes' => 'Format Foto Barang 1 harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_2.mimes' => 'Format Foto Barang 2 harus gambar (jpeg, png, jpg, webp).',
            'foto_barang_3.mimes' => 'Format Foto Barang 3 harus gambar (jpeg, png, jpg, webp).',
        ]);

        $pengguna = auth()->check()
            ? auth()->user()
            : Pengguna::where(['nomor_wa' => $request->input('nomor_wa')])->first();

        if (!$pengguna) {
            $pesanBelumDaftar = 'Nomor WhatsApp belum terdaftar. Silakan daftar akun nasabah terlebih dahulu.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'      => false,
                    'message'      => $pesanBelumDaftar,
                    'errors'       => ['nomor_wa' => [$pesanBelumDaftar]],
                    'register_url' => route('auth.register'),
                ], 422);
            }

            return back()
                ->withErrors(['nomor_wa' => $pesanBelumDaftar])
                ->withInput();
        }

        return DB::transaction(function () use ($request, $pengguna) {
            $pathKtp     = $request->file('foto_ktp')->store('surat-identitas', 'public');
            $pathBarang1 = $request->file('foto_barang_1')->store('foto-barang', 'public');
            $pathBarang2 = $request->file('foto_barang_2')->store('foto-barang', 'public');
            $pathBarang3 = $request->file('foto_barang_3')->store('foto-barang', 'public');

            $kodeBooking = 'ZC-' . strtoupper(Str::random(6));

            PengajuanGadai::create([
                'id_pengguna'      => $pengguna->id,
                'kode_booking'     => $kodeBooking,
                'alamat'           => $request->input('alamat'),
                'foto_ktp'         => $pathKtp,
                'foto_barang_1'    => $pathBarang1,
                'foto_barang_2'    => $pathBarang2,
                'foto_barang_3'    => $pathBarang3,
                'deskripsi_barang' => $request->input('deskripsi'),
                'status'           => 'menunggu',
            ]);

            (new LayananWhatsApp())->kirimPesanPendaftaran(
                $request->input('nomor_wa'),
                $pengguna->nama_lengkap,
                $kodeBooking
            );

            $suksesInfo = [
                'booking' => $kodeBooking,
                'nama'    => $pengguna->nama_lengkap,
                'waktu'   => now()->format('d M Y H:i'),
            ];
            session()->put('gadai_sukses_info', $suksesInfo);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengajuan Gadai Berhasil Dikirim!',
                    'data'    => $suksesInfo,
                ]);
            }

            if (auth()->check() && auth()->user()->peran === 'nasabah') {
                return redirect()->route('user.barang')->with('success', 'Pengajuan Gadai Berhasil Dikirim!');
            }

            return redirect()->route('home')->with('success', 'Pengajuan Gadai Berhasil Dikirim!');
        });
    }

    /**
     * Menghapus notifikasi sukses pengajuan gadai dari session.
     */
    public function hapusNotif()
    {
        session()->forget('gadai_sukses_info');
        return back();
    }
}
