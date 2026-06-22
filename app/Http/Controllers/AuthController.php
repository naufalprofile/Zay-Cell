<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AuthController
 * Mengelola fungsionalitas autentikasi premium, termasuk login, logout,
 * serta alur Forgot Password dan Reset Password.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman login premium.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nama_lengkap' => 'required',
            'password'     => 'required',
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'password.required'     => 'Password (NIK) wajib diisi.',
        ]);

        // 2. Proses Percobaan Login
        if (Auth::attempt(['nama_lengkap' => $credentials['nama_lengkap'], 'password' => $credentials['password']])) {
            // Jika berhasil, buat session baru (regenerate) agar aman dari session fixation
            $request->session()->regenerate();

            // [KOMENTAR INDO] Simpan plain password ke session untuk ditampilkan di halaman profil
            $request->session()->put('user_plain_password', $credentials['password']);

            // Hapus pesan sukses pengajuan gadai setelah login berhasil agar tidak muncul lagi di home page
            $request->session()->forget('gadai_sukses_info');
            
            // 3. LOGIC REDIRECT: Cek perannya dan lempar ke dashboard yang sesuai
            if (auth()->user()->peran === 'admin') {
                // Jika dia Admin, lempar ke Dashboard Admin
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // Jika dia Nasabah, lempar ke Dashboard Nasabah
            return redirect()->intended(route('user.dashboard'));
        }

        // 4. Jika Gagal Login
        // Kita gunakan pesan umum agar profesional bagi Admin maupun Nasabah
        return back()->withErrors(['auth' => 'Username atau Password salah.'])->withInput();
    }

    /**
     * Menampilkan halaman Lupa Password premium.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Memproses permintaan lupa password (Simulasi dan Integrasi WA).
     * 
     * [KOMENTAR INDO]
     * Method ini memproses form lupa password.
     * Pertama, nomor WhatsApp yang diinput dibersihkan dan disesuaikan formatnya menjadi +628...
     * Kedua, sistem mencari pengguna dengan nomor tersebut di database.
     * Ketiga, jika ditemukan, link reset dibuat dan dikirim via LayananWhatsApp langsung ke nomor nasabah.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['nomor_wa' => 'required']);
        
        // Bersihkan dan standarkan format nomor WhatsApp (sama seperti pendaftaran)
        $nomor_wa = $request->input('nomor_wa');
        $nomor_wa = preg_replace('/[^0-9+]/', '', (string) $nomor_wa);

        if (str_starts_with($nomor_wa, '0')) {
            $nomor_wa = '+62' . substr($nomor_wa, 1);
        } elseif (str_starts_with($nomor_wa, '62')) {
            $nomor_wa = '+' . $nomor_wa;
        } elseif (!str_starts_with($nomor_wa, '+62')) {
            $nomor_wa = '+62' . $nomor_wa;
        }

        // Cari pengguna berdasarkan nomor WA hasil normalisasi (menggunakan array untuk menghindari error PHP0417 parser IDE)
        $user = Pengguna::where(['nomor_wa' => $nomor_wa])->first();
        
        if (!$user) {
            return back()->withErrors(['nomor_wa' => 'Nomor WhatsApp tidak terdaftar.']);
        }

        // Generate token dummy untuk keperluan reset password
        $token = Str::random(60);
        $resetLink = route('auth.reset', ['token' => $token, 'wa' => $nomor_wa]);

        // Kirim link reset secara resmi ke nomor WhatsApp nasabah
        $layananWa = new \App\Services\LayananWhatsApp();
        $layananWa->kirimPesanReset($nomor_wa, $user->nama_lengkap, $resetLink);
        
        return redirect()->route('auth.reset', ['token' => $token, 'wa' => $nomor_wa])
            ->with('status', 'Link reset password telah dikirim ke WhatsApp Anda.');
    }

    /**
     * Menampilkan halaman Reset Password premium.
     */
    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', [
            'token' => $request->token,
            'nomor_wa' => $request->wa
        ]);
    }

    /**
     * Memproses reset password baru.
     * 
     * [KOMENTAR INDO]
     * Method ini memproses update PIN/Password baru.
     * Nomor WA dinormalisasi kembali agar pembaruan data pengguna di database tidak salah sasaran.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'nomor_wa' => 'required',
            'password' => 'required|numeric|digits:6|confirmed',
        ], [
            'password.digits' => 'PIN baru harus 6 digit.',
            'password.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        // Bersihkan dan standarkan format nomor WhatsApp sebelum memproses
        $nomor_wa = $request->input('nomor_wa');
        $nomor_wa = preg_replace('/[^0-9+]/', '', (string) $nomor_wa);

        if (str_starts_with($nomor_wa, '0')) {
            $nomor_wa = '+62' . substr($nomor_wa, 1);
        } elseif (str_starts_with($nomor_wa, '62')) {
            $nomor_wa = '+' . $nomor_wa;
        } elseif (!str_starts_with($nomor_wa, '+62')) {
            $nomor_wa = '+62' . $nomor_wa;
        }

        // Menggunakan array untuk menghindari error PHP0417 parser IDE
        $user = Pengguna::where(['nomor_wa' => $nomor_wa])->first();
        
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
            return redirect()->route('admin.login')->with('success', 'PIN berhasil diperbarui. Silakan login.');
        }

        return back()->withErrors(['error' => 'Gagal memperbarui PIN.']);
    }

    /**
     * Proses Logout (Admin & Nasabah).
     * Menggunakan guard('web') agar session benar-benar terhapus.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
