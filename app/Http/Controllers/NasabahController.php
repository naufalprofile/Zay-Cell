<?php

namespace App\Http\Controllers;

use App\Models\PengajuanGadai;
use App\Models\PesanGadai;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * NasabahController
 * ==================
 * Mengelola seluruh fitur dashboard nasabah:
 * - Dashboard Utama (ringkasan)
 * - Barang Gadai Saya (daftar + filter)
 * - Tagihan & Jatuh Tempo
 * - Live Chat (daftar + ruang chat + polling)
 * - Profil & Keamanan
 * - Cetak Laporan PDF (bukti negosiasi)
 */
class NasabahController extends Controller
{
    // ============================================================
    // DASHBOARD UTAMA — Ringkasan status nasabah
    // ============================================================
    public function dashboard()
    {
        $id_pengguna = Auth::id();

        // Ambil semua pengajuan milik nasabah yang sedang login
        $daftarGadai = PengajuanGadai::where('id_pengguna', $id_pengguna)->latest()->get();

        return view('user.dashboard', compact('daftarGadai'));
    }

    // ============================================================
    // AJUKAN GADAI BARU — Halaman form pengajuan
    // ============================================================
    public function ajukanGadai()
    {
        return view('user.ajukan-gadai');
    }

    // ============================================================
    // BARANG GADAI SAYA — Daftar barang + filter status
    // ============================================================
    public function barangGadai(Request $request)
    {
        $id_pengguna = Auth::id();

        // Query dasar: semua barang milik nasabah ini
        $query = PengajuanGadai::where('id_pengguna', $id_pengguna)->latest();

        // Terapkan filter status jika ada (contoh: ?status=aktif)
        if ($request->has('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Terapkan fitur search jika ada
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                  ->orWhere('deskripsi_barang', 'like', "%{$search}%");
            });
        }

        $daftarGadai = $query->get();

        return view('user.barang-gadai', compact('daftarGadai'));
    }

    // ============================================================
    // TAGIHAN & JATUH TEMPO — Pinjaman aktif + indikator warna + filter
    // ============================================================
    public function tagihan(Request $request)
    {
        $id_pengguna = Auth::id();

        // Ambil hanya gadai yang statusnya 'aktif' (sedang berjalan)
        $query = PengajuanGadai::where('id_pengguna', $id_pengguna)
            ->where('status', 'aktif')
            ->orderBy('tanggal_jatuh_tempo', 'asc'); // Urutkan yang paling dekat jatuh tempo

        // Filter berdasarkan pencarian nama barang atau kode booking
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                  ->orWhere('deskripsi_barang', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan tanggal jatuh tempo
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal_jatuh_tempo', $request->tanggal);
        }

        $daftarTagihan = $query->get();

        return view('user.tagihan', compact('daftarTagihan'));
    }

    // ============================================================
    // CETAK BUKTI TRANSAKSI (PDF) — Cetak tanda terima per tagihan
    // ============================================================
    public function cetakPdf($id)
    {
        // Pastikan barang ini milik nasabah yang sedang login
        $tagihan = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);

        return view('user.pdf-transaksi', compact('tagihan'));
    }

    // ============================================================
    // LIVE CHAT — Daftar barang yang bisa di-chat + badge belum dibaca
    // ============================================================
    public function liveChat()
    {
        $id_pengguna = Auth::id();

        // Ambil semua pengajuan gadai beserta jumlah pesan belum dibaca
        $daftarGadai = PengajuanGadai::where('id_pengguna', $id_pengguna)
            ->withCount(['pesanGadai as pesan_belum_dibaca' => function ($query) {
                // Hitung pesan yang BUKAN dari nasabah ini DAN belum dibaca
                $query->where('id_pengirim', '!=', Auth::id())
                      ->where('is_baca', false);
            }])
            ->latest()
            ->get();

        return view('user.live-chat', compact('daftarGadai'));
    }

    // ============================================================
    // CHAT ROOM — Ruang chat per pengajuan gadai
    // ============================================================
    public function chatRoom($id)
    {
        // Pastikan barang ini milik nasabah yang sedang login (Security)
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);

        // MARK AS READ: Tandai semua pesan dari admin sebagai sudah dibaca
        // Tanpa kode ini, badge notifikasi tidak akan pernah hilang!
        PesanGadai::where('id_pengajuan', $id)
            ->where('id_pengirim', '!=', Auth::id())
            ->update(['is_baca' => true]);

        // Ambil riwayat pesan untuk ditampilkan
        $riwayatPesan = PesanGadai::where('id_pengajuan', $id)->oldest()->get();

        return view('user.chat-room', compact('gadai', 'riwayatPesan'));
    }

    // ============================================================
    // POLLING PESAN — JSON response untuk JavaScript fetch()
    // Dipanggil setiap 5 detik oleh setInterval di client
    // ============================================================
    public function ambilPesan($id)
    {
        // Verifikasi kepemilikan barang
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);
        $namaNasabah = Auth::user()->nama_lengkap;

        // Cek apakah admin sedang mengetik (jika timestamp < 6 detik yang lalu)
        $isAdminTyping = false;
        if ($gadai->typing_admin_at && $gadai->typing_admin_at->diffInSeconds(now()) < 6) {
            $isAdminTyping = true;
        }

        // Ambil semua pesan terbaru
        $pesan = PesanGadai::where('id_pengajuan', $id)
            ->oldest()
            ->get()
            ->map(function ($p) use ($namaNasabah) {
                // Format data untuk JavaScript
                return [
                    'id'             => $p->id,
                    'isi_pesan'      => $p->isi_pesan,
                    'file_gambar'    => $p->file_gambar ? asset('storage/' . $p->file_gambar) : null,
                    'peran_pengirim' => $p->peran_pengirim,
                    'nama_pengirim'  => $p->peran_pengirim === 'admin' ? 'Admin Zay Cell' : $namaNasabah,
                    'waktu'          => $p->created_at->format('H:i'),
                    'milik_saya'     => $p->id_pengirim == Auth::id(),
                ];
            });

        return response()->json([
            'pesan' => $pesan,
            'is_typing' => $isAdminTyping
        ]);
    }

    // ============================================================
    // DETAIL BARANG — Halaman detail pengajuan (sudah ada sebelumnya)
    // ============================================================
    public function detail($id)
    {
        // Pastikan barang ini milik nasabah yang sedang login
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);

        // Ambil riwayat chat untuk pengajuan ini
        $riwayatPesan = PesanGadai::where('id_pengajuan', $id)->oldest()->get();

        return view('user.detail', compact('gadai', 'riwayatPesan'));
    }

    // ============================================================
    // KIRIM PESAN — Nasabah mengirim chat ke Admin (Teks + Gambar)
    // ============================================================
    public function kirimPesan(Request $request, $id)
    {
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);

        $request->validate([
            'pesan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Batas 2MB
        ]);

        // Pastikan ada salah satu: pesan atau gambar
        if (!$request->pesan && !$request->hasFile('gambar')) {
            return response()->json(['error' => 'Pesan atau gambar harus diisi.'], 422);
        }

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            // Simpan gambar ke storage public (Folder chat-images)
            $pathGambar = $request->file('gambar')->store('chat-images', 'public');
        }

        PesanGadai::create([
            'id_pengajuan'   => $id,
            'id_pengirim'    => Auth::id(),
            'isi_pesan'      => $request->pesan ?? '',
            'file_gambar'    => $pathGambar,
            'peran_pengirim' => 'nasabah',
        ]);

        // Reset status mengetik setelah kirim
        $gadai->update(['typing_nasabah_at' => null]);

        return response()->json(['success' => true]);
    }

    // ============================================================
    // UPDATE TYPING — Update timestamp saat nasabah mengetik
    // ============================================================
    public function updateTyping($id)
    {
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);
        $gadai->update(['typing_nasabah_at' => now()]);
        return response()->json(['success' => true]);
    }

    // ============================================================
    // PROFIL & KEAMANAN — Halaman edit profil nasabah
    // ============================================================
    public function profil()
    {
        $pengguna = Auth::user();
        return view('user.profil', compact('pengguna'));
    }

    // ============================================================
    // UPDATE PROFIL — Proses update nama, WA, dan password
    // ============================================================
    public function updateProfil(Request $request)
    {
        $pengguna = Auth::user();

        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nomor_wa'     => 'required|string|max:15',
            'password_baru' => 'nullable|string|min:6|max:6', // PIN 6 digit (opsional)
        ]);

        // Update nama dan nomor WA
        $pengguna->nama_lengkap = $request->nama_lengkap;
        $pengguna->nomor_wa = $request->nomor_wa;

        // Update password jika diisi
        if ($request->filled('password_baru')) {
            $pengguna->password = Hash::make($request->password_baru);
        }

        $pengguna->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

}

