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
     * Memproses permintaan lupa password (Simulasi).
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['nomor_wa' => 'required']);
        
        // Cari pengguna berdasarkan nomor WA
        $user = Pengguna::where('nomor_wa', $request->nomor_wa)->first();
        
        if (!$user) {
            return back()->withErrors(['nomor_wa' => 'Nomor WhatsApp tidak terdaftar.']);
        }

        // Dalam sistem nyata, kirim pesan WA berisi link reset.
        // Di sini kita simulasikan dengan redirect ke reset page dengan token dummy.
        $token = Str::random(60);
        
        return redirect()->route('auth.reset', ['token' => $token, 'wa' => $request->nomor_wa])
            ->with('status', 'Link reset password telah dikirim ke WhatsApp Anda (Simulasi).');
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

        $user = Pengguna::where('nomor_wa', $request->nomor_wa)->first();
        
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
