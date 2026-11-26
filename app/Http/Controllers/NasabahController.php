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

        // Ambil pengajuan gadai yang memiliki riwayat chat beserta status baca pesan
        $daftarGadai = PengajuanGadai::where('id_pengguna', $id_pengguna)
            ->whereHas('pesanGadai')
            ->withCount([
                'pesanGadai as pesan_belum_dibaca' => function ($query) use ($id_pengguna) {
                    // Pesan dari admin yang belum dibaca nasabah (untuk badge merah)
                    $query->where('id_pengirim', '!=', $id_pengguna)
                          ->where('is_baca', false);
                },
                'pesanGadai as pesan_nasabah_belum_dibaca_admin' => function ($query) use ($id_pengguna) {
                    // Pesan dari nasabah yang belum dilihat/dibaca oleh admin (untuk filter Sudah/Belum Dibaca)
                    $query->where('id_pengirim', $id_pengguna)
                          ->where('is_baca', false);
                },
            ])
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

        // Helper untuk format bulan Indonesia
        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        // Ambil semua pesan terbaru
        $pesan = PesanGadai::where('id_pengajuan', $id)
            ->oldest()
            ->get()
            ->map(function ($p) use ($namaNasabah, $bulanIndo) {
                $tgl = $p->created_at;
                $waktuFormatted = $tgl->format('H:i') . ' · ' . $tgl->format('d') . ' ' . $bulanIndo[$tgl->format('n')] . ' ' . $tgl->format('Y');

                // Format data untuk JavaScript
                return [
                    'id'             => $p->id,
                    'isi_pesan'      => $p->isi_pesan,
                    'file_gambar'    => $p->file_gambar ? asset('storage/' . $p->file_gambar) : null,
                    'peran_pengirim' => $p->peran_pengirim,
                    'nama_pengirim'  => $p->peran_pengirim === 'admin' ? 'Admin Zay Cell' : $namaNasabah,
                    'waktu'          => $waktuFormatted,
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

        // Validasi input: gambar dibatasi maksimal 900 KB (di bawah 1 MB) agar hemat kuota internet nasabah
        $request->validate([
            'pesan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:900',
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
        
        // [KOMENTAR INDO] Ambil plain password dari session untuk ditampilkan di form (jika tersedia)
        $plainPassword = session('user_plain_password', '');

        return view('user.profil', compact('pengguna', 'plainPassword'));
    }

    // ============================================================
    // UPDATE PROFIL — Proses update nama, WA, dan password
    // ============================================================
    // Validasi server-side:
    // - Nama      : wajib huruf (unicode) & spasi saja
    // - Nomor WA  : wajib angka / format +62
    // - Password  : opsional, minimal 6 karakter jika diisi
    // ============================================================
    public function updateProfil(Request $request)
    {
        $pengguna = Auth::user();

        // [KOMENTAR INDO] Validasi input dengan pesan error Bahasa Indonesia
        $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:255', 'regex:/^[\pL\s.\'\-]+$/u'],
            'nomor_wa'      => ['required', 'string', 'max:20', 'regex:/^[0-9+]+$/'],
            'password_baru' => ['nullable', 'string', 'min:6', 'max:255'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.regex'    => 'Nama hanya boleh berisi huruf dan spasi.',
            'nomor_wa.required'     => 'Nomor WhatsApp wajib diisi.',
            'nomor_wa.regex'        => 'Nomor WhatsApp hanya boleh berisi angka.',
            'password_baru.min'     => 'Password baru minimal 6 karakter.',
        ]);

        // [KOMENTAR INDO] Update nama dan nomor WA
        $pengguna->nama_lengkap = $request->nama_lengkap;
        $pengguna->nomor_wa = $request->nomor_wa;

        // [KOMENTAR INDO] Update password jika password baru diisi dan berbeda dari yang tersimpan saat ini
        if ($request->filled('password_baru')) {
            if (!Hash::check($request->password_baru, $pengguna->password)) {
                $pengguna->password = Hash::make($request->password_baru);
                session()->put('user_plain_password', $request->password_baru);
            }
        }

        $pengguna->save();

        // [KOMENTAR INDO] Redirect kembali dengan toast sukses
        return back()->with('success', 'Berhasil disimpan.');
    }

    // ============================================================
    // HAPUS CHAT — Menghapus seluruh riwayat chat (dari sisi nasabah)
    // ============================================================
    public function hapusChat($id)
    {
        // Pastikan barang ini milik nasabah yang sedang login
        $gadai = PengajuanGadai::where('id_pengguna', Auth::id())->findOrFail($id);
        
        // Hapus semua pesan di riwayat chat ini
        PesanGadai::where('id_pengajuan', $id)->delete();

        return back()->with('success', 'Seluruh riwayat percakapan berhasil dihapus.');
    }

    // ============================================================
    // EDIT PESAN — Mengubah isi pesan yang sudah dikirim oleh nasabah
    // ============================================================
    public function editPesan(Request $request, $id)
    {
        // Validasi input pesan
        $request->validate([
            'pesan' => 'required|string|max:1000'
        ]);

        $pesan = PesanGadai::findOrFail($id);

        // Security check: Pastikan pengedit adalah nasabah yang mengirim pesan tersebut
        if ($pesan->id_pengirim != Auth::id()) {
            return response()->json(['error' => 'Anda tidak memiliki hak untuk mengedit pesan ini.'], 403);
        }

        // Simpan perubahan pesan
        $pesan->update([
            'isi_pesan' => $request->pesan
        ]);

        return response()->json(['success' => true]);
    }

    // ============================================================
    // HAPUS PESAN — Menghapus satu pesan di ruang chat (oleh nasabah)
    // ============================================================
    public function hapusPesan($id)
    {
        $pesan = PesanGadai::findOrFail($id);

        // Security check: Hanya nasabah yang mengirim pesan ini yang bisa menghapusnya
        if ($pesan->id_pengirim != Auth::id()) {
            return response()->json(['error' => 'Anda tidak memiliki hak untuk menghapus pesan ini.'], 403);
        }

        $pesan->delete();

        return response()->json(['success' => true]);
    }
}

