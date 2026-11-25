<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\LayananWhatsApp;
use App\Support\NomorWa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * AuthController
 * Mengelola seluruh alur autentikasi (login, daftar nasabah, logout,
 * lupa password, dan reset password) secara clean dan reusable.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna (Admin & Nasabah).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nama_lengkap' => 'required|string',
            'password'     => 'required|string',
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'password.required'     => 'Password wajib diisi.',
        ]);

        $namaLengkap = trim($credentials['nama_lengkap']);

        if (Auth::attempt(['nama_lengkap' => $namaLengkap, 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            // Simpan plain password ke session untuk sinkronisasi form profil
            $request->session()->put('user_plain_password', $credentials['password']);
            $request->session()->forget('gadai_sukses_info');

            return redirect()->intended(
                auth()->user()->peran === 'admin'
                    ? route('admin.dashboard')
                    : route('user.dashboard')
            );
        }

        return back()
            ->withErrors(['auth' => 'Nama Lengkap atau Password salah.'])
            ->withInput($request->only('nama_lengkap'));
    }

    /**
     * Menampilkan halaman pendaftaran akun nasabah.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun nasabah baru.
     * Password diambil langsung dari input pendaftaran nasabah (bukan dari NIK).
     */
    public function register(Request $request)
    {
        $request->merge([
            'nama_lengkap' => trim((string) $request->input('nama_lengkap')),
            'nomor_wa'     => NomorWa::normalisasi($request->input('nomor_wa')),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\s.\'\-]+$/u',
                'unique:pengguna,nama_lengkap',
            ],
            'nomor_wa' => NomorWa::rules(unique: true),
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'nama_lengkap.min'      => 'Nama Lengkap minimal 3 karakter.',
            'nama_lengkap.regex'    => 'Nama Lengkap hanya boleh berisi huruf, spasi, titik, petik, atau strip.',
            'nama_lengkap.unique'   => 'Nama Lengkap sudah terdaftar. Silakan login atau gunakan nama lain.',
            'nomor_wa.required'     => 'Nomor WhatsApp wajib diisi.',
            'nomor_wa.regex'        => 'Nomor WhatsApp harus diawali +628 dan hanya berisi angka (contoh: +6281234567890).',
            'nomor_wa.unique'       => 'Nomor WhatsApp sudah terdaftar. Silakan login.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        Pengguna::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'nomor_wa'     => $validated['nomor_wa'],
            'password'     => Hash::make($validated['password']),
            'peran'        => 'nasabah',
        ]);

        return redirect()
            ->route('admin.login')
            ->with('success', 'Pendaftaran nasabah berhasil! Silakan masuk menggunakan Nama Lengkap dan Password yang Anda buat.')
            ->withInput(['nama_lengkap' => $validated['nama_lengkap']]);
    }

    /**
     * Menampilkan halaman Lupa Password.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Memproses permintaan lupa password dan mengirim instruksi reset via WhatsApp.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['nomor_wa' => 'required']);

        $nomorWa = NomorWa::normalisasi($request->input('nomor_wa'));
        $user = Pengguna::where(['nomor_wa' => $nomorWa])->first();

        if (!$user) {
            return back()
                ->withErrors(['nomor_wa' => 'Nomor WhatsApp tidak terdaftar.'])
                ->withInput();
        }

        $token = Str::random(60);
        $resetLink = route('auth.reset', ['token' => $token, 'wa' => $nomorWa]);

        (new LayananWhatsApp())->kirimPesanReset($nomorWa, $user->nama_lengkap, $resetLink);

        return redirect()
            ->route('auth.reset', ['token' => $token, 'wa' => $nomorWa])
            ->with('status', 'Link reset password telah dikirim ke WhatsApp Anda.');
    }

    /**
     * Menampilkan halaman Reset Password.
     */
    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', [
            'token'    => $request->token,
            'nomor_wa' => $request->wa,
        ]);
    }

    /**
     * Memproses penyimpanan password baru dari halaman Reset Password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'nomor_wa' => 'required',
            'password' => ['required', 'string', 'min:6', 'max:255', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $nomorWa = NomorWa::normalisasi($request->input('nomor_wa'));
        $user = Pengguna::where(['nomor_wa' => $nomorWa])->first();

        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route('admin.login')
                ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
        }

        return back()->withErrors(['error' => 'Gagal memperbarui password.']);
    }

    /**
     * Proses Logout (Admin & Nasabah).
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
