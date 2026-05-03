<?php

namespace App\Http\Controllers;

use App\Models\PengajuanGadai;
use App\Models\PesanGadai;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AdminController
 * ================
 * Mengelola seluruh fitur dashboard admin:
 * - Dashboard Utama (ringkasan metrics)
 * - Pinjaman Aktif (gadai aktif + indikator warna jatuh tempo)
 * - Riwayat Transaksi (lunas & terlelang)
 * - Barang Gadai (seluruh data, semua status, filter lengkap)
 * - Live Chat (daftar nasabah + filter + ruang chat + polling)
 * - Pengaturan (profil admin)
 * - Detail & Manajemen Gadai (verifikasi, input finansial, eksekusi)
 */
class AdminController extends Controller
{
    // ============================================================
    // DASHBOARD UTAMA — Metrics cards + antrean pengajuan
    // ============================================================
    public function dashboard(Request $request)
    {
        // Mendapatkan parameter filter dari URL
        $status = $request->query('status');

        // Query dasar dengan Eager Loading agar cepat
        $query = PengajuanGadai::with('pemilik')->latest();

        // Terapkan filter jika ada parameter status
        if ($status) {
            if ($status === 'riwayat') {
                $query->whereIn('status', ['lunas', 'terlelang']);
            } else {
                $query->where('status', $status);
            }
        }

        $daftarPengajuan = $query->get();

        return view('admin.dashboard', compact('daftarPengajuan'));
    }

    // ============================================================
    // PINJAMAN AKTIF — Gadai status=aktif + indikator jatuh tempo
    // Warna: Biru (aman) / Kuning (≤2 hari) / Merah (sudah lewat)
    // ============================================================
    public function pinjamanAktif()
    {
        // Ambil semua gadai aktif, urutkan yang paling dekat jatuh tempo
        $daftarPinjaman = PengajuanGadai::with('pemilik')
            ->where('status', 'aktif')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get();

        return view('admin.pinjaman-aktif', compact('daftarPinjaman'));
    }

    // ============================================================
    // RIWAYAT TRANSAKSI — Gadai lunas & terlelang
    // ============================================================
    public function riwayat(Request $request)
    {
        $query = PengajuanGadai::with('pemilik')->latest();

        // Filter: lunas, terlelang, atau semua riwayat
        if ($request->has('filter') && $request->filter !== 'semua') {
            $query->where('status', $request->filter);
        } else {
            $query->whereIn('status', ['lunas', 'terlelang']);
        }

        $daftarRiwayat = $query->get();

        // Hitung total pendapatan bunga dari gadai lunas
        $totalPendapatan = PengajuanGadai::where('status', 'lunas')
            ->get()
            ->sum(function ($item) {
                return ($item->nominal_pinjaman * ($item->persentase_bunga ?? 0)) / 100;
            });

        return view('admin.riwayat', compact('daftarRiwayat', 'totalPendapatan'));
    }

    // ============================================================
    // BARANG GADAI — Seluruh barang dari semua nasabah, semua status
    // ============================================================
    public function barangGadai(Request $request)
    {
        $query = PengajuanGadai::with('pemilik')->latest();

        // Filter berdasarkan status
        if ($request->has('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan pencarian (nama nasabah atau deskripsi barang)
        if ($request->has('cari') && $request->cari) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('deskripsi_barang', 'like', "%{$cari}%")
                  ->orWhere('kode_booking', 'like', "%{$cari}%")
                  ->orWhereHas('pemilik', function ($q2) use ($cari) {
                      $q2->where('nama_lengkap', 'like', "%{$cari}%");
                  });
            });
        }

        $daftarBarang = $query->get();

        return view('admin.barang-gadai', compact('daftarBarang'));
    }

    // ============================================================
    // LIVE CHAT — Daftar semua nasabah + filter + badge belum dibaca
    // ============================================================
    public function liveChat(Request $request)
    {
        // Ambil semua pengajuan gadai beserta jumlah pesan belum dibaca
        $query = PengajuanGadai::with('pemilik')
            ->withCount(['pesanGadai as pesan_belum_dibaca' => function ($q) {
                // Hitung pesan dari nasabah yang belum dibaca admin
                $q->where('peran_pengirim', 'nasabah')
                  ->where('is_baca', false);
            }])
            ->latest();

        // Filter berdasarkan parameter
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'belum_dibaca':
                    // Hanya tampilkan yang ada pesan belum dibaca
                    $query->whereHas('pesanGadai', function ($q) {
                        $q->where('peran_pengirim', 'nasabah')->where('is_baca', false);
                    });
                    break;
                case 'sudah_dibaca':
                    // Yang semua pesannya sudah dibaca
                    $query->whereDoesntHave('pesanGadai', function ($q) {
                        $q->where('peran_pengirim', 'nasabah')->where('is_baca', false);
                    });
                    break;
                case 'belum_bayar':
                    $query->where('status', 'aktif');
                    break;
                case 'sudah_bayar':
                    $query->where('status', 'lunas');
                    break;
            }
        }

        $daftarChat = $query->get();

        return view('admin.live-chat', compact('daftarChat'));
    }

    // ============================================================
    // CHAT ROOM ADMIN — Ruang chat per pengajuan gadai
    // ============================================================
    public function chatRoom($id)
    {
        $gadai = PengajuanGadai::with('pemilik')->findOrFail($id);

        // MARK AS READ: Tandai semua pesan dari nasabah sebagai sudah dibaca
        // Tanpa kode ini, badge notifikasi tidak akan pernah hilang!
        PesanGadai::where('id_pengajuan', $id)
            ->where('id_pengirim', '!=', Auth::id())
            ->update(['is_baca' => true]);

        // Ambil riwayat pesan
        $riwayatPesan = PesanGadai::where('id_pengajuan', $id)->oldest()->get();

        return view('admin.chat-room', compact('gadai', 'riwayatPesan'));
    }

    // ============================================================
    // POLLING PESAN ADMIN — JSON response untuk JavaScript fetch()
    // ============================================================
    public function ambilPesan($id)
    {
        $gadai = PengajuanGadai::with('pemilik')->findOrFail($id);
        $namaNasabah = $gadai->pemilik->nama_lengkap ?? 'Nasabah';

        // Cek apakah nasabah sedang mengetik (jika timestamp < 6 detik yang lalu)
        $isNasabahTyping = false;
        if ($gadai->typing_nasabah_at && $gadai->typing_nasabah_at->diffInSeconds(now()) < 6) {
            $isNasabahTyping = true;
        }

        $pesan = PesanGadai::where('id_pengajuan', $id)
            ->oldest()
            ->get()
            ->map(function ($p) use ($namaNasabah) {
                return [
                    'id'             => $p->id,
                    'isi_pesan'      => $p->isi_pesan,
                    'file_gambar'    => $p->file_gambar ? asset('storage/' . $p->file_gambar) : null,
                    'peran_pengirim' => $p->peran_pengirim,
                    'nama_pengirim'  => $p->peran_pengirim === 'admin' ? 'Admin' : $namaNasabah,
                    'waktu'          => $p->created_at->format('H:i'),
                    'milik_saya'     => $p->id_pengirim == Auth::id(),
                ];
            });

        return response()->json([
            'pesan' => $pesan,
            'is_typing' => $isNasabahTyping
        ]);
    }

    // ============================================================
    // UPDATE TYPING — Update timestamp saat admin mengetik
    // ============================================================
    public function updateTyping($id)
    {
        $gadai = PengajuanGadai::findOrFail($id);
        $gadai->update(['typing_admin_at' => now()]);
        return response()->json(['success' => true]);
    }

    // ============================================================
    // PENGATURAN — Halaman profil admin
    // ============================================================
    public function pengaturan()
    {
        $pengguna = Auth::user();

        // Hitung statistik sistem untuk ditampilkan
        $totalNasabah = Pengguna::where('peran', 'nasabah')->count();
        $totalTransaksi = PengajuanGadai::count();

        return view('admin.pengaturan', compact('pengguna', 'totalNasabah', 'totalTransaksi'));
    }

    // ============================================================
    // UPDATE PENGATURAN — Proses update profil admin
    // ============================================================
    public function updatePengaturan(Request $request)
    {
        $pengguna = Auth::user();

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nomor_wa'      => 'required|string|max:15',
            'password_baru' => 'nullable|string|min:6|max:6',
        ]);

        $pengguna->nama_lengkap = $request->nama_lengkap;
        $pengguna->nomor_wa = $request->nomor_wa;

        if ($request->filled('password_baru')) {
            $pengguna->password = Hash::make($request->password_baru);
        }

        $pengguna->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    // ============================================================
    // DETAIL PENGAJUAN — Halaman verifikasi + input finansial
    // ============================================================
    public function detail($id)
    {
        $gadai = PengajuanGadai::with('pemilik')->findOrFail($id);

        // Ambil riwayat percakapan
        $riwayatPesan = PesanGadai::where('id_pengajuan', $id)->oldest()->get();

        return view('admin.detail', compact('gadai', 'riwayatPesan'));
    }

    // ============================================================
    // UPDATE STATUS — Cairkan, Tebus, atau Lelang
    // ============================================================
    public function updateStatus(Request $request, $id)
    {
        $pengajuan = PengajuanGadai::findOrFail($id);

        $request->validate([
            'nominal_pinjaman' => 'required|numeric|min:0',
            'persentase_bunga' => 'required|integer',
            'status'           => 'required|string',
        ]);

        // Hitung tenor dari input (default 30 hari), pastikan di-cast ke integer
        $tenorHari = (int) $request->input('tenor_hari', 30);

        $pengajuan->update([
            'nominal_pinjaman'    => $request->nominal_pinjaman,
            'persentase_bunga'    => $request->persentase_bunga,
            'status'              => $request->status,
            'tanggal_jatuh_tempo' => now()->addDays($tenorHari),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status gadai #' . $pengajuan->kode_booking . ' berhasil diperbarui.');
    }

    // ============================================================
    // KIRIM PESAN — Admin mengirim chat ke Nasabah (Teks + Gambar)
    // ============================================================
    public function kirimPesan(Request $request, $id)
    {
        $gadai = PengajuanGadai::findOrFail($id);

        $request->validate([
            'pesan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Pastikan ada pesan atau gambar
        if (!$request->pesan && !$request->hasFile('gambar')) {
            return response()->json(['error' => 'Pesan atau gambar harus diisi.'], 422);
        }

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('chat-images', 'public');
        }

        PesanGadai::create([
            'id_pengajuan'   => $id,
            'id_pengirim'    => Auth::id(),
            'isi_pesan'      => $request->pesan ?? '',
            'file_gambar'    => $pathGambar,
            'peran_pengirim' => 'admin',
        ]);

        // Reset status mengetik
        $gadai->update(['typing_admin_at' => null]);

        return response()->json(['success' => true]);
    }
}
